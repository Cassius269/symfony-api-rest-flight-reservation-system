<?php

namespace App\State;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProviderInterface;
use App\Dto\CopilotResponseDto;
use App\Entity\Copilot;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

/**
 * @implements ProviderInterface<CopilotResponseDto>
 */
class CopilotStateProvider implements ProviderInterface
{
    // Injection de dépendances
    /**
     * @param ProviderInterface<Copilot> $itemProvider
     */
    public function __construct(
        #[Autowire(service: 'api_platform.doctrine.orm.state.item_provider')]
        private readonly ProviderInterface $itemProvider
    ) {
    }

    public function provide(Operation $operation, array $uriVariables = [], array $context = []): ?object
    {
        // Récuperer le copilote
        $data = $this->itemProvider->provide($operation, $uriVariables, $context);

        // dd($data);
        if (! $data) {
            throw new NotFoundHttpException('Ressource copilote introuvable');
        }

        // Préparer la réponse à renvoyer au client
        $copilotDto = new CopilotResponseDto();
        $copilotDto->id = $data->getId();
        $copilotDto->firstname = $data->getFirstname();
        $copilotDto->lastname = $data->getLastname();
        $copilotDto->email = $data->getEmail();

        return $copilotDto;
    }
}
