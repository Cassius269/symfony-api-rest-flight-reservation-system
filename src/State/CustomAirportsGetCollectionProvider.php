<?php

namespace App\State;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProviderInterface;
use App\Dto\AirportResponseDto;
use App\Dto\CityResponseDto;
use App\Entity\Airport;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

/**
 * @implements ProviderInterface<AirportResponseDto>
 */
class CustomAirportsGetCollectionProvider implements ProviderInterface
{
    // Injection de dépendance
    /**
     * @param ProviderInterface<Airport> $provider
     */
    public function __construct(
        #[Autowire(service: 'api_platform.doctrine.orm.state.collection_provider')]
        private readonly ProviderInterface $provider
    ) {
    }

    /**
     * @return array<AirportResponseDto>
     */
    public function provide(Operation $operation, array $uriVariables = [], array $context = []): array
    {
        // Retrieve the state from somewhere
        $data = $this->provider->provide($operation, $uriVariables, $context);

        // dd($data);

        // Retourner la réponse au client sous la forme d'une collection de de DTOS
        $response = [];
        foreach ($data as $airport) {
            $airportDto = new AirportResponseDto();
            $airportDto->id = $airport->getId();
            $airportDto->name = $airport->getName();

            $cityDto = new CityResponseDto();
            $cityDto->name = $airport->getCity()->getName();
            $cityDto->countryName = $airport->getCity()->getCountry()->getName();

            $airportDto->city = $cityDto;

            $response[] = $airportDto;
        }

        return $response;
    }
}
