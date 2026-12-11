<?php

namespace App\State;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProviderInterface;
use App\Dto\CityResponseDto;
use App\Entity\City;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

/**
 * @implements ProviderInterface<CityResponseDto>
 */
class CustomCityGetCollectionStateProvier implements ProviderInterface
{
    // Injection de dépendances
    /**
     * @param ProviderInterface<City> $providerInterface
     */
    public function __construct(
        #[Autowire(service: 'api_platform.doctrine.orm.state.collection_provider')]
        private readonly ProviderInterface $providerInterface
    ) {
    }

    /**
     * @return array<CityResponseDto>
     */
    public function provide(Operation $operation, array $uriVariables = [], array $context = []): array
    {
        // Rechercher toutes les villes
        $data = $this->providerInterface->provide($operation, $uriVariables, $context);

        if (! $data) {
            throw new NotFoundHttpException('Aucune destination trouvée');
        }

        $results = [];

        foreach ($data as $city) {
            $cityDto = new CityResponseDto();
            $cityDto->id = $city->getId();
            $cityDto->name = $city->getName();
            $cityDto->zipCode = $city->getZipCode();
            $cityDto->countryName = $city->getCountry()->getName();

            $results[] = $cityDto; // stocker le DTO de chaque ville dans un tableau de résultat
        }

        return $results; // renvoyer le résultat au client
    }
}
