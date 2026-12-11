<?php

namespace App\State;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use ApiPlatform\Validator\Exception\ValidationException;
use App\Dto\AirplaneModelRequestDto;
use App\Dto\AirplaneModelResponseDto;
use App\Repository\AirplaneModelRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Validator\Validator\ValidatorInterface;

/**
 * @implements ProcessorInterface<AirplaneModelRequestDto, AirplaneModelResponseDto>
 */
class UpdateAirplaneModelProcessor implements ProcessorInterface
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly AirplaneModelRepository $airplaneRepository,
        private readonly ValidatorInterface $validator
    ) {
    }

    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): AirplaneModelResponseDto
    {
        // 1ère façon : mettre à jour une ressource de type avion en utilisant un DTO
        // Rechercher la ressource à mettre à jour sans exposer l'entité
        $airplane = $this->airplaneRepository->findOneById($uriVariables['id']);

        $airplane->setModel($data->model)
            ->setCapacity($data->capacity)
            ->setUpdatedAt(new \DateTime());

        // Valider les données
        // Validation des données avant envoi en base de données
        $errors = $this->validator->validate($airplane); // rechercher les erreurs ne remplissant pas les contraintes de validation des données de l'entité Article

        // Si il n'y a pas d'erreur trouvée
        $errors = $this->validator->validate($airplane);

        if (count($errors) > 0) {
            throw new ValidationException($errors);
        }

        // Envoyer la ressource au serveur
        $this->entityManager->flush();

        // Préparer la réponse sous forme de DTO
        $airplaneResponseDto = new AirplaneModelResponseDto();
        $airplaneResponseDto->model = $airplane->getModel();
        $airplaneResponseDto->capacity = $airplane->getCapacity();

        return $airplaneResponseDto;

        // 2ème façon de mettre à jour la donnée, sans utilisation de DTO
        // $data->setUpdatedAt(new \DateTime()); // mettre à jour la date de mise à la date du jour

        // $this->entityManager->flush(); // envoyer la ressource de type avion à jour au serveur
        // return $data; // renvoyer la donnée reçu en tant que résultat
    }
}
