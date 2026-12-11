<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Delete;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Patch;
use ApiPlatform\Metadata\Post;
use App\Dto\AirportRequestDto;
use App\Entity\Trait\DateTrait;
use App\Repository\AirportRepository;
use App\State\AirportStateProvider;
use App\State\CustomAirportsGetCollectionProvider;
use App\State\InsertAirportStateProcessor;
use App\State\UpdateAirportProcessor;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: AirportRepository::class)]
#[UniqueEntity(
    fields: ['name', 'city'],
    message: 'Le nom de l\'aéroport doit unique dans une ville',
    errorPath: 'name' // lier le message d'erreur au champs name de l'aéroport
)]
#[UniqueEntity(
    fields: ['iataCode'],
    message: 'Le code IATA doit être unique'
)]
#[ApiResource(
    security: "is_granted('ROLE_ADMIN')",
    operations: [
        new Get( // endpoint pour récuperer un aéroport depuis son ID
            provider: AirportStateProvider::class // traitement personnalisé de récupération d'un aéroport
        ),
        new GetCollection( // endpoint pour récuperer toutes les ressources de type aéroport
            provider: CustomAirportsGetCollectionProvider::class // traitement personnalisé de récupération des aéroports
        ),
        new Post( // endpoint pour créer un nouvel aéroport
            input: AirportRequestDto::class, // support des données envoyés côtés clients
            processor: InsertAirportStateProcessor::class // traitement personnalisé pour la création d'un nouvel aéroport
        ),
        new Patch( // endpoint pour mettre à jour un aéroport
            input: AirportRequestDto::class,
            processor: UpdateAirportProcessor::class
        ),
        new Delete(), // endpoint pour supprimer une ressource aéroport à l'aide de son ID
    ]
)]
class Airport
{
    // Importer le trait des dates de création et mise à jour
    use DateTrait;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 40, nullable: false)]
    #[Assert\NotBlank(message: 'Le nom de l\'aéroport est obligatoire')]
    #[Assert\Length(
        min: 10,
        max: 40,
        minMessage: 'Le nom de l\'aéroport doit être composé de plus de 10 caractères minimum',
        maxMessage: 'Le nom de l\'aéroport doit avoir moins de 40 caractères'
    )]
    private string $name;

    #[ORM\Column(length: 3, nullable: false)]
    #[Assert\NotBlank(message: 'Le code IATA est obligatoire')]
    #[Assert\Length(
        exactly: 3, // le nombre exact de caractères à entrer
        exactMessage: 'Le code IATA est composé de 3 caractères',
    )]
    private string $iataCode;

    #[ORM\ManyToOne(inversedBy: 'airports')]
    #[ORM\JoinColumn(nullable: false)]
    #[Assert\NotBlank(message: 'La ville où se trouve l\'aéroport est obligatoire')]
    private City $city;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;

        return $this;
    }

    public function getIataCode(): ?string
    {
        return $this->iataCode;
    }

    public function setIataCode(string $iataCode): static
    {
        $this->iataCode = $iataCode;

        return $this;
    }

    public function getCity(): ?City
    {
        return $this->city;
    }

    public function setCity(?City $city): static
    {
        $this->city = $city;

        return $this;
    }
}
