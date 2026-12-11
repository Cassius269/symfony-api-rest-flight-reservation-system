<?php

namespace App\State;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\Pagination\PaginatorInterface;
use ApiPlatform\State\Pagination\TraversablePaginator;
use ApiPlatform\State\ProviderInterface;
use App\Dto\AirplaneResponseDto;
use App\Dto\AirportResponseDto;
use App\Dto\CaptainResponseDto;
use App\Dto\CityResponseDto;
use App\Dto\CompanyResponseDto;
use App\Dto\FlightResponseDto;
use App\Entity\Flight;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

/**
 * @implements ProviderInterface<FlightResponseDto>
 */
class CustomFlightsGetCollection implements ProviderInterface
{
    // Injection de dépendance(s)
    /**
     * @param ProviderInterface<Flight> $providerInterface
     */
    public function __construct(
        #[Autowire(service: 'api_platform.doctrine.orm.state.collection_provider')]
        private readonly ProviderInterface $providerInterface
    ) {
    }

    /**
     * @return TraversablePaginator<FlightResponseDto>
     */
    public function provide(Operation $operation, array $uriVariables = [], array $context = []): TraversablePaginator
    {
        // Récupérer les ressources dans le serveur
        $data = $this->providerInterface->provide($operation, $uriVariables, $context);

        // dd($context['filters']);
        // dd($data);
        if (! $data instanceof PaginatorInterface) {
            throw new \LogicException(
                'Expected a PaginatorInterface from the Doctrine provider.'
            );
        }

        // Préparer la réponse à envoyer au client
        $results = [];

        foreach ($data as $flight) {
            $flightResponseDto = new FlightResponseDto();
            $flightResponseDto->id = $flight->getId();
            $flightResponseDto->dateDeparture = $flight->getDateDeparture();
            $flightResponseDto->dateArrival = $flight->getDateArrival();
            $flightResponseDto->price = (float) $flight->getPrice();
            $flightResponseDto->isDirect = $flight->isDirect();
            $flightResponseDto->status = $flight->getStatus()->getName();
            $flightResponseDto->createdAt = $flight->getCreatedAt();
            $flightResponseDto->updatedAt = $flight->getUpdatedAt();

            $companyResponseDto = new CompanyResponseDto();
            $companyResponseDto->id = $flight->getCompany()->getId();
            $companyResponseDto->name = $flight->getCompany()->getName();
            $flightResponseDto->company = $companyResponseDto;

            $airportDepartureDto = new AirportResponseDto();
            $cityDeparture = new CityResponseDto();
            $cityDeparture->name = $flight->getAirportDeparture()->getCity()->getName();
            $cityDeparture->countryName = $flight->getAirportDeparture()->getCity()->getCountry()->getName();

            $airportDepartureDto->name = $flight->getAirportDeparture()->getName();
            $airportDepartureDto->city = $cityDeparture;

            $airportArrivalDto = new AirportResponseDto();
            $cityArrival = new CityResponseDto();
            $cityArrival->name = $flight->getAirportArrival()->getCity()->getName();
            $cityArrival->countryName = $flight->getAirportArrival()->getCity()->getCountry()->getName();

            $airportArrivalDto->name = $flight->getAirportArrival()->getName();
            $airportArrivalDto->city = $cityArrival;

            $flightResponseDto->airportDeparture = $airportDepartureDto;
            $flightResponseDto->airportArrival = $airportArrivalDto;

            $airplaneResponseDto = new AirplaneResponseDto();
            // $airplaneResponseDto->id = $flight->getAirplane()->getId();
            // $airplaneResponseDto->reference = $flight->getAirplane()->getReference();
            $airplaneResponseDto->airplaneModel = $flight->getAirplane()->getAirplaneModel()->getModel();

            $flightResponseDto->airplane = $airplaneResponseDto;

            $captainResponseDto = new CaptainResponseDto();
            $captainResponseDto->id = $flight->getCaptain()->getId();
            $captainResponseDto->firstname = $flight->getCaptain()->getFirstname();
            $captainResponseDto->lastname = $flight->getCaptain()->getLastname();
            $captainResponseDto->email = $flight->getCaptain()->getEmail();

            $flightResponseDto->captain = $captainResponseDto;

            $results[] = $flightResponseDto;
        }

        // Retourner des résultats paginables avec les options de page courante par exemple
        return new TraversablePaginator(
            new \ArrayIterator(($results)),
            $data->getCurrentPage(),
            $data->getItemsPerPage(),
            $data->getTotalItems()
        );
    }
}
