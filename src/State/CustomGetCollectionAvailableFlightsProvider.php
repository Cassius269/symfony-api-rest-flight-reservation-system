<?php

namespace App\State;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProviderInterface;
use App\Dto\AvailableFlightResponseDto;
use App\Dto\CityResponseDto;
use App\Repository\FlightRepository;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

/**
 * @implements ProviderInterface<AvailableFlightResponseDto>
 */
class CustomGetCollectionAvailableFlightsProvider implements ProviderInterface
{
    // Injection de dépendances
    public function __construct(
        private readonly FlightRepository $flightRepository
    ) {
    }

    /**
     * @return list<AvailableFlightResponseDto>
     */
    public function provide(Operation $operation, array $uriVariables = [], array $context = []): array
    {
        // Rechercher tous les vols disponibles
        $availableFlights = $this->flightRepository->findAvailableFlights();

        if (! $availableFlights) {
            throw new NotFoundHttpException('Aucun vol disponible trouvé');
        }

        $availableFlightsResults = [];

        foreach ($availableFlights as $flight) {
            $flightDto = new AvailableFlightResponseDto();
            $flightDto->id = $flight['id'];

            // dd($flight);
            $cityDepartureDto = new CityResponseDto();
            $cityDepartureDto->name = $flight['airportDeparture'];

            $cityArrivalDto = new CityResponseDto();
            $cityArrivalDto->name = $flight['airportArrival'];

            $flightDto->cityDeparture = $cityDepartureDto;
            $flightDto->cityArrival = $cityArrivalDto;

            $flightDto->dateDeparture = $flight['dateDeparture'];
            $flightDto->dateArrival = $flight['dateArrival'];

            $flightDto->capacity = $flight['capacity'];
            $flightDto->passengerCount = $flight['passengerCount'];

            $availableFlightsResults[] = $flightDto;
        }

        return $availableFlightsResults;
    }
}
