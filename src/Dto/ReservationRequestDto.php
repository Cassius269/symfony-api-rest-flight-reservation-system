<?php

namespace App\Dto;

// Création d'un DTO pour le transfert de données lors de la création de ressource de type Réservation
class ReservationRequestDto
{
    public ?string $price = null;

    public ?PassengerRequestDto $passenger = null;

    public ?FlightRequestDto $flight = null;

    public ?string $status = null;
}
