<?php

namespace App\State;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProviderInterface;
use App\Dto\CaptainResponseDto;
use App\Entity\Captain;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

/**
 * @implements ProviderInterface<CaptainResponseDto>
 */
class CustomCaptainsGetCollectionStateProvider implements ProviderInterface
{
    // Injection de dépendances(s)
    /**
     * @param ProviderInterface<Captain> $collectionProvider
     */
    public function __construct(
        #[Autowire(service: 'api_platform.doctrine.orm.state.collection_provider')]
        private readonly ProviderInterface $collectionProvider
    ) {
    }

    /**
     * @return list<CaptainResponseDto>
     */
    public function provide(Operation $operation, array $uriVariables = [], array $context = []): array
    {
        // Récupérer les commandants de bord
        $data = $this->collectionProvider->provide($operation, $uriVariables, $context);
        // dd($data->count());
        if (! is_iterable($data)) {
            throw new \LogicException('Le provider de collection doit retourner un itérable.');
        }

        // Construire la réponse à retourner au client (navigateur par exemple)
        $response = [];

        foreach ($data as $captain) {
            // dd($captain->getId());
            $captainDto = new CaptainResponseDto();
            $captainDto->id = $captain->getId();
            $captainDto->firstname = $captain->getFirstname();
            $captainDto->lastname = $captain->getFirstname();
            $captainDto->email = $captain->getEmail();

            $response[] = $captainDto;
        }
        if ($response === []) {
            throw new NotFoundHttpException('Aucun commandant de bord disponible');
        }

        return $response;
    }
}
