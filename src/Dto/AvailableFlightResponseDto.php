<?php

namespace App\Dto;

use DateTimeInterface;

class AvailableFlightResponseDto
{
    public ?int $id = null;

    public DateTimeInterface $dateDeparture;

    public DateTimeInterface $dateArrival;

    public ?CityResponseDto $cityDeparture = null;

    public ?CityResponseDto $cityArrival = null;

    public ?int $capacity = null;

    public ?int $passengerCount = null;
}
