<?php

namespace App\State;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProviderInterface;
use App\Dto\AirplaneModelResponseDto;
use App\Entity\AirplaneModel;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

/**
 * @implements ProviderInterface<AirplaneModelResponseDto>
 */
class AirplaneModelStateProvider implements ProviderInterface
{
    /**
     * @param ProviderInterface<AirplaneModel> $itemProvider
     */
    public function __construct(
        #[Autowire(service: 'api_platform.doctrine.orm.state.item_provider')]
        private readonly ProviderInterface $itemProvider
    ) {
    }

    public function provide(Operation $operation, array $uriVariables = [], array $context = []): AirplaneModelResponseDto
    {
        $data = $this->itemProvider->provide($operation, $uriVariables, $context);

        if (! $data) {
            throw new NotFoundHttpException('Aucun avion retrouvé avec l\'id fourni');
        }

        $airplaneDto = new AirplaneModelResponseDto();
        $airplaneDto->id = $data->getId();
        $airplaneDto->model = $data->getModel();
        $airplaneDto->capacity = $data->getCapacity();

        return $airplaneDto;
    }
}
