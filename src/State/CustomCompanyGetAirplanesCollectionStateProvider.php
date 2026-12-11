<?php

namespace App\State;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\Pagination\PaginatorInterface;
use ApiPlatform\State\Pagination\TraversablePaginator;
use ApiPlatform\State\ProviderInterface;
use App\Dto\AirplaneModelResponseDto;
use App\Dto\AirplaneResponseDto;
use App\Dto\CompanyResponseDto;
use App\Entity\Airplane;
use ArrayIterator;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

/**
 * @implements ProviderInterface<AirplaneResponseDto>
 */
class CustomCompanyGetAirplanesCollectionStateProvider implements ProviderInterface
{
    /**
     * @param ProviderInterface<Airplane> $providerInterface
     */
    public function __construct(
        #[Autowire(service: 'api_platform.doctrine.orm.state.collection_provider')]
        private readonly ProviderInterface $providerInterface
    ) {
    }

    public function provide(Operation $operation, array $uriVariables = [], array $context = []): ?TraversablePaginator
    {
        // Retrieve the state from somewhere
        $data = $this->providerInterface->provide($operation, $uriVariables, $context);

        if (! $data instanceof PaginatorInterface) {
            throw new \LogicException('La data n\'est pas paginable');
        }

        $results = [];

        foreach ($data as $airplane) {
            // dd($airplane);

            $airplaneResponseDto = new AirplaneResponseDto();
            $airplaneResponseDto->id = $airplane->getId();
            $airplaneResponseDto->reference = $airplane->getReference();
            $airplaneResponseDto->airplaneModel = $airplane->getAirplaneModel()->getModel();

            $companyResponseDto = new CompanyResponseDto();
            $companyResponseDto->name = $airplane->getCompany()->getName();
            $airplaneResponseDto->company = $companyResponseDto;

            $airplaneModelResponeDto = new AirplaneModelResponseDto();
            $airplaneModelResponeDto->capacity = $airplane->getAirplaneModel()->getCapacity();
            $airplaneResponseDto->model = $airplaneModelResponeDto;

            $results[] = $airplaneResponseDto;
        }

        // Retourner des résultats paginables avec les options de page courante par exemple
        return new TraversablePaginator(
            new ArrayIterator(($results)),
            $data->getCurrentPage(),
            $data->getItemsPerPage(),
            $data->getTotalItems()
        );
    }
}
