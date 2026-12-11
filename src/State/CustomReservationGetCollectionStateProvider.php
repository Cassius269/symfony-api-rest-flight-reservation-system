<?php

namespace App\State;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\Pagination\PaginatorInterface;
use ApiPlatform\State\Pagination\TraversablePaginator;
use ApiPlatform\State\ProviderInterface;
use App\Dto\AirportResponseDto;
use App\Dto\CityResponseDto;
use App\Dto\FlightResponseDto;
use App\Dto\PassengerResponseDto;
use App\Dto\ReservationResponseDto;
use App\Entity\Reservation;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

/**
 * @implements ProviderInterface<ReservationResponseDto>
 */
class CustomReservationGetCollectionStateProvider implements ProviderInterface
{
    /**
     * @param ProviderInterface<Reservation> $collectionProvider
     */
    public function __construct(
        #[Autowire(service: 'api_platform.doctrine.orm.state.collection_provider')]
        private readonly ProviderInterface $collectionProvider,
    ) {
    }

    /**
     * @return TraversablePaginator<ReservationResponseDto>|list<ReservationResponseDto>
     */
    public function provide(
        Operation $operation,
        array $uriVariables = [],
        array $context = []
    ): TraversablePaginator|array {
        // Récupérer la liste des réservations classiques ou bien par filtre
        $data = $this->collectionProvider->provide($operation, $uriVariables, $context);

        if (! is_iterable($data)) {
            return [];
        }

        $results = [];

        foreach ($data as $reservation) {
            // Création d'un Dto de réservation
            $reservationDto = new ReservationResponseDto();
            $reservationDto->id = $reservation->getId();
            $reservationDto->numberFlightSeat = $reservation->getNumberFlightSeat();
            $reservationDto->passengerNameRecord = $reservation->getPassengerNameRecord();
            $reservationDto->price = (float) $reservation->getPrice();
            $reservationDto->status = $reservation->getStatus()->getName();

            // Création d'un Dto imbriqué de passager
            $passengerDto = new PassengerResponseDto();
            $passengerDto->firstname = $reservation->getPassenger()->getFirstname();
            $passengerDto->lastname = $reservation->getPassenger()->getLastname();
            $passengerDto->email = $reservation->getPassenger()->getEmail();

            $flightDto = new FlightResponseDto();

            $reservationDto->passenger = $passengerDto;
            $reservationDto->flight = $flightDto;

            // Création des Dto imbriqués des villes de départ et d'arrivée
            $cityDeparture = new CityResponseDto();
            $cityDeparture->name = $reservation->getFlight()->getAirportDeparture()->getCity()->getName();
            $cityDeparture->countryName = $reservation->getFlight()->getAirportDeparture()->getCity()->getCountry()->getName();

            $cityArrival = new CityResponseDto();
            $cityArrival->name = $reservation->getFlight()->getAirportArrival()->getCity()->getName();
            $cityArrival->countryName = $reservation->getFlight()->getAirportArrival()->getCity()->getCountry()->getName();

            $airportDeparture = new AirportResponseDto();
            $airportArrival = new AirportResponseDto();
            $airportDeparture->city = $cityDeparture;
            $airportArrival->city = $cityArrival;

            $flightDto->airportDeparture = $airportDeparture;
            $flightDto->airportArrival = $airportArrival;

            if ($reservation->getFlight()->isDirect()) {
                $flightDto->dateDeparture = $reservation->getFlight()->getDateDeparture();
                $flightDto->dateArrival = $reservation->getFlight()->getDateArrival();
            }

            // Ajouter chaque réservation trouvée à la liste des résultats
            $results[] = $reservationDto;
        }

        // Retourner un résultat paginable avec les options de page courante
        if ($data instanceof PaginatorInterface) {
            return new TraversablePaginator(
                new \ArrayIterator($results),
                $data->getCurrentPage(),
                $data->getItemsPerPage(),
                $data->getTotalItems()
            );
        }

        return $results;
    }
}
