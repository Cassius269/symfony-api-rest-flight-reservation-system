<?php

namespace App\State;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use ApiPlatform\Validator\ValidatorInterface;
use App\Dto\CityRequestDto;
use App\Dto\CityResponseDto;
use App\Entity\City;
use App\Repository\CountryRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

/**
 * @implements ProcessorInterface<CityRequestDto, CityResponseDto>
 */
class CityStateProcessor implements ProcessorInterface
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly CountryRepository $countryRepository,
        private readonly ValidatorInterface $validator
    ) {
    }

    /**
     * @param CityRequestDto $data
     */
    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): CityResponseDto
    {
        // dd($data);
        // Rechercher le pays si il est déjà présent dans le serveur
        $isCountryExist = $this->countryRepository->findOneBy([
            'name' => $data->country,
        ]);

        // dd($data);
        if (! $isCountryExist) {
            throw new NotFoundHttpException("Le pays '{$data->country}' n'est pas disponible dans la liste des destinations.");
        }

        // Création d'un nouvel objet City
        $city = new City();
        $city->setCreatedAt(new \DateTimeImmutable())
            ->setName($data->name)
            ->setZipCode($data->zipCode)
            ->setCountry($isCountryExist);

        // Lève une exception si l'entité est invalide
        $this->validator->validate($city); // rechercher les erreurs ne remplissant pas les contraintes de validation des données de l'entité Article

        // Créer la requête et envoyer en base de données Si il n'y a pas d'erreur trouvée
        $this->entityManager->persist($city);
        $this->entityManager->flush();

        // Préparer la réponse à renvoyer au client
        $cityDto = new CityResponseDto();
        $cityDto->name = $city->getName();
        $cityDto->countryName = $city->getCountry()->getName();

        return $cityDto;
    }
}
