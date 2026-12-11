<?php

namespace App\State;

use ApiPlatform\Metadata\Exception\AccessDeniedException;
use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Dto\CaptainRequestDto;
use App\Dto\CaptainResponseDto;
use App\Repository\CaptainRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

/**
 * @implements ProcessorInterface<CaptainRequestDto, CaptainResponseDto>
 */
class UpdateCaptainStateProcessor implements ProcessorInterface
{
    // Injection de dépendance(s)
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly CaptainRepository $captainRepository,
        private readonly Security $security
    ) {
    }

    /**
     * @param CaptainRequestDto $data
     */
    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): CaptainResponseDto
    {
        // dd($data);
        $isCaptainExist = $this->captainRepository->find($uriVariables['id']);

        if ($isCaptainExist === null) {
            throw new NotFoundHttpException('Aucun commandant de bord trouvé avec cet ID');
        }

        // Vérifier la permission de l'utilisateur pour mettre à jour la ressource via un voter
        if (! $this->security->isGranted('CAPTAIN_EDIT', $isCaptainExist)) {
            throw new AccessDeniedException('Accès refusé car vous n\'est ni ADMIN ni auteur des données personnelles');
        }

        // Envoyer les modifications au serveur de l'API
        if (isset($data->firstname)) {
            $isCaptainExist->setFirstname($data->firstname);
        }

        if (isset($data->lastname)) {
            $isCaptainExist->setLastname($data->lastname);
        }

        if (isset($data->email)) {
            $isCaptainExist->setEmail($data->email);
        }

        $isCaptainExist->setUpdatedAt(new \DateTime('now'));

        $this->entityManager->flush();

        // Préparer une réponse à renvoyer au client à l'aide de DTO
        $captainDto = new CaptainResponseDto();
        $captainDto->id = $isCaptainExist->getId();
        $captainDto->firstname = $isCaptainExist->getFirstname();
        $captainDto->lastname = $isCaptainExist->getLastname();
        $captainDto->email = $isCaptainExist->getEmail();
        $captainDto->createdAt = $isCaptainExist->getCreatedAt();
        $captainDto->updatedAt = $isCaptainExist->getUpdatedAt();

        return $captainDto;
    }
}
