<?php

namespace App\State;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Dto\StatusRequestDto;
use App\Dto\StatusResponseDto;
use App\Entity\Status;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpKernel\Exception\UnprocessableEntityHttpException;
use Symfony\Component\Validator\Validator\ValidatorInterface;

/**
 *  @implements ProcessorInterface<StatusRequestDto, StatusResponseDto>
 */
class InsertStatusProcessor implements ProcessorInterface
{
    // Injection de dépendance(s)
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly ValidatorInterface $validator
    ) {
    }

    /**
     * @param StatusRequestDto $data
     */
    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): StatusResponseDto
    {
        // dd($data);
        if (! $data->name) {
            throw new UnprocessableEntityHttpException('Aucune donnée formatable trouvée');
        }

        $status = new Status();
        $status->setName($data->name)
            ->setCreatedAt(new \DateTimeImmutable());

        // Vérifier les contraintes de validation des données
        $this->validator->validate($status); // rechercher les erreurs ne remplissant pas les contraintes de validation des données de l'entité Article

        // Si il n'y a pas d'erreur trouvée
        // Persister et envoyer en base de données la nouvelle ressource de type Status
        $this->entityManager->persist($status);
        $this->entityManager->flush();

        // Préparer la réponse à envoyer au client
        $statusDto = new StatusResponseDto();
        $statusDto->name = $status->getName();
        $statusDto->createdAt = $status->getCreatedAt();

        return $statusDto;
    }
}
