<?php

namespace App\State;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\Pagination\PaginatorInterface;
use ApiPlatform\State\Pagination\TraversablePaginator;
use ApiPlatform\State\ProviderInterface;
use App\Dto\CompanyResponseDto;
use App\Entity\Company;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

/**
 * @implements ProviderInterface<CompanyResponseDto>
 */
class CustomCompaniesGetCollectionStateProvider implements ProviderInterface
{
    /**
     * @param ProviderInterface<Company> $providerInterface
     */
    public function __construct(
        #[Autowire(service: 'api_platform.doctrine.orm.state.collection_provider')]
        private readonly ProviderInterface $providerInterface
    ) {
    }

    /**
     * @return TraversablePaginator<CompanyResponseDto>
     */
    public function provide(Operation $operation, array $uriVariables = [], array $context = []): TraversablePaginator
    {
        // Récupérer les ressources dans le serveur
        $data = $this->providerInterface->provide($operation, $uriVariables, $context);

        if (! $data instanceof PaginatorInterface) {
            throw new \LogicException(
                'Expected a PaginatorInterface from the Doctrine provider.'
            );
        }
        // dd($context['filters']);
        // dd($data);
        // Préparer la réponse à envoyer au client
        $results = [];

        foreach ($data as $company) {
            $companyResponseDto = new CompanyResponseDto();
            $companyResponseDto->id = $company->getId();
            $companyResponseDto->name = $company->getName();
            $companyResponseDto->codeIata = $company->getIataCode();

            $results[] = $companyResponseDto;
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
