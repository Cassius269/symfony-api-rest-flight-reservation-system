<?php

namespace App\State;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use ApiPlatform\Validator\ValidatorInterface;
use App\Entity\Passenger;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

// Ce processor n'utilise pas de DTO, il utilise directement l'entité, ensuite les groupes de sérialisation pour choisir les champs exposés à l'affichage du résultat

/**
 * @implements ProcessorInterface<Passenger, Passenger>
 */
class InsertPassengerProcessor implements ProcessorInterface
{
    /**
     * @param ProcessorInterface<Passenger, Passenger> $processor
     */
    public function __construct(
        private readonly UserPasswordHasherInterface $passwordHasher,
        #[Autowire(service: 'api_platform.doctrine.orm.state.persist_processor')]
        private readonly ProcessorInterface $processor,
        private readonly ValidatorInterface $validator
    ) {
    }

    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): Passenger
    {
        // dd($data);

        // Hasher le mot de passe du nouveau passager
        $hashedPassword = $this->passwordHasher->hashPassword(
            $data,
            $data->getPassword()
        );

        // Mettre à jour le mot de passe de l'utilisateur par celui qui est hashé
        $data->setPassword($hashedPassword);

        // Définir le rôle des passagers par défaut
        $data->setRoles(['ROLE_PASSENGER']);

        // Ajouter la date de création d'un nouvel utilisateur
        $data->setCreatedAt(new \DateTimeImmutable());

        // Ajoutez les groupes de sérialisation au contexte
        $context['groups'] = ['passenger:read'];

        // Vérifier les contraintes de validation des données
        $this->validator->validate($data);

        return $this->processor->process($data, $operation, $uriVariables, $context);
    }
}
