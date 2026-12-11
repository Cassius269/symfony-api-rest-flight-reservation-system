<?php

namespace App\State;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use ApiPlatform\Validator\ValidatorInterface;
use App\Dto\AirportRequestDto;
use App\Dto\AirportResponseDto;
use App\Dto\CityResponseDto;
use App\Entity\Airport;
use App\Repository\AirportRepository;
use App\Repository\CityRepository;
use App\Repository\CountryRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpKernel\Exception\UnprocessableEntityHttpException;

/**
 * @implements ProcessorInterface<AirportRequestDto, AirportResponseDto>
 */
class InsertAirportStateProcessor implements ProcessorInterface
{
    // Injection de dépendance
    public function __construct(
        private readonly AirportRepository $airportRepository,
        private readonly CityRepository $cityRepository,
        private readonly EntityManagerInterface $entityManager,
        private readonly ValidatorInterface $validator,
        private readonly CountryRepository $countryRepository
    ) {
    }

    /**
     * @param AirportRequestDto $data
     */
    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): AirportResponseDto
    {
        //  dd($data);

        $isCityExist = $this->cityRepository->findOneBy(
            [
                'name' => $data->city->name,
                'zipCode' => $data->city->zipCode,
            ]
        );

        // dd($isCityExist);

        // Vérifier si l'aéroport n'existe pas déjà dans la ville choisie
        $isAirportExist = $this->airportRepository->findOneBy([
            'name' => $data->name,
            'city' => $data->city->name,
        ]);

        // dd($isAirportExist);

        // Si l'aéroprt existe, envoyer un message d'erreur
        if ($isAirportExist) {
            throw new UnprocessableEntityHttpException(message: 'Un aéroport similaire existe dans la même ville');
        }

        $isExistCountry = $this->countryRepository->findOneBy([
            'name' => $data->city->country,
        ]);

        // dd($isExistCountry);

        // Si le pays n'existe, renvoyer une exception
        if ($isExistCountry === null) {
            throw new UnprocessableEntityHttpException('Le pays renseigné ' . $data->city->country . " n'existe pas dans le système");
        }

        // Si la ville n'existe pas, renvoyer une exception
        if ($isCityExist === null) {
            throw new UnprocessableEntityHttpException('La ville renseignée ' . $data->city->name . " n'existe pas dans le système");
        }

        // Si l'aéroport n'existe pas, en créer
        $airport = new Airport();
        $airport->setName($data->name)
            ->setIataCode($data->codeIata)
            ->setCreatedAt(new \DateTimeImmutable());

        $airport->setCity($isCityExist);

        // Vérifier les contraintes de validation avant d'envoyer la ressource au serveur
        $this->validator->validate($airport);

        // Persister et envoyer au serveur de base de données si pas d'exceptions d'erreurs lancées
        $this->entityManager->persist($airport);
        $this->entityManager->flush();

        // Retourner une réponse au client sous forme de DTO
        $cityResponseDto = new CityResponseDto();
        $cityResponseDto->name = $airport->getCity()->getName();
        $cityResponseDto->countryName = $airport->getCity()->getCountry()->getName();
        $cityResponseDto->zipCode = $airport->getCity()->getZipCode();

        $airportResponseDto = new AirportResponseDto();
        $airportResponseDto->id = $airport->getId();
        $airportResponseDto->name = $airport->getName();
        $airportResponseDto->codeIata = $airport->getIataCode();
        $airportResponseDto->city = $cityResponseDto;
        $airportResponseDto->createdAt = $airport->getCreatedAt();

        // dd($airportResponseDto);

        return $airportResponseDto;
    }
}
