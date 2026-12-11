<?php

namespace App\State;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\Pagination\PaginatorInterface;
use ApiPlatform\State\Pagination\TraversablePaginator;
use ApiPlatform\State\ProviderInterface;
use App\Dto\PassengerResponseDto;
use App\Entity\Passenger;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

/**
 * @implements ProviderInterface<PassengerResponseDto>
 */
final readonly class CustomPassengerGetCollectionStateProvider implements ProviderInterface
{
    /**
     * @param ProviderInterface<Passenger> $collectionProvider
     */
    public function __construct(
        #[Autowire(service: 'api_platform.doctrine.orm.state.collection_provider')]
        private ProviderInterface $collectionProvider
    ) {
    }

    /**
     * @return TraversablePaginator<PassengerResponseDto>|list<PassengerResponseDto>
     */
    public function provide(
        Operation $operation,
        array $uriVariables = [],
        array $context = []
    ): TraversablePaginator|array {
        $passengers = $this->collectionProvider->provide(
            $operation,
            $uriVariables,
            $context
        );

        if (! is_iterable($passengers)) {
            return [];
        }

        $results = [];

        foreach ($passengers as $passenger) {
            $dto = new PassengerResponseDto();
            $dto->id = $passenger->getId();
            $dto->firstname = $passenger->getFirstname();
            $dto->lastname = $passenger->getLastname();
            $dto->email = $passenger->getEmail();

            $results[] = $dto;
        }

        if ($passengers instanceof PaginatorInterface) {
            return new TraversablePaginator(
                new \ArrayIterator($results),
                $passengers->getCurrentPage(),
                $passengers->getItemsPerPage(),
                $passengers->getTotalItems()
            );
        }

        return $results;
    }
}
