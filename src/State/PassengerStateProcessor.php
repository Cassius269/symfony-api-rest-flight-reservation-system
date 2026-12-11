<?php

namespace App\State;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use ApiPlatform\Validator\ValidatorInterface;
use App\Dto\PassengerRequestDto;
use App\Dto\PassengerResponseDto;
use App\Entity\Passenger;
use App\Service\HashPasswordService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpKernel\Exception\UnprocessableEntityHttpException;

// Ce processor utilise le principe de Data Transfert Object (pas besoin de groupe de sérialisation avec les DTO)

/**
 * @implements ProcessorInterface<PassengerRequestDto, PassengerResponseDto>
 */
class PassengerStateProcessor implements ProcessorInterface
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly HashPasswordService $hashPasswordService,
        private readonly ValidatorInterface $validator
    ) {
    }

    /**
     * @param PassengerRequestDto $data
     */
    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): object
    {
        // dd($data);

        // Si aucun utilisateur n'utilise le mail
        if (! isset($data->firstname) || ! isset($data->lastname) || ! isset($data->email)) {
            throw new UnprocessableEntityHttpException(json_encode(
                [
                    'message' => 'réponse mal formatée',
                ]
            ));
        }
        // Créer un nouvel objet ressource Passenger
        $passenger = new Passenger();
        $passenger->setCreatedAt(new \DateTimeImmutable())
            ->setFirstname($data->firstname)
            ->setLastname($data->lastname)
            ->setEmail($data->email)
            ->setRoles(['ROLE_PASSENGER']);

        // Hasher le mot de passe  et le stoker dans le nouvel objet Passenger depuis le service personnalisé
        $plainTextPassword = $data->password;
        $this->hashPasswordService->hashPassword($plainTextPassword, $passenger);

        // Vérifier les contraintes de validation avant d'envoyer la ressource au serveur
        $this->validator->validate($passenger);

        // Enregistrer et envoyer en base de données le nouveau passager
        $this->entityManager->persist($passenger);
        $this->entityManager->flush();

        // Retourner au client le  DTO de réponse
        $passengerResponseDto = new PassengerResponseDto();
        $passengerResponseDto->id = $passenger->getId();
        $passengerResponseDto->firstname = $passenger->getFirstname();
        $passengerResponseDto->lastname = $passenger->getLastname();
        $passengerResponseDto->email = $passenger->getEmail();

        return $passengerResponseDto;
    }
}
