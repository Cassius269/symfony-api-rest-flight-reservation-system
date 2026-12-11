<?php

namespace App\Service;

use App\Entity\User;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class HashPasswordService
{
    // Injection de dépendance
    public function __construct(
        private readonly UserPasswordHasherInterface $passwordHasher,
    ) {
    }

    public function hashPassword(string $plainTextPassword, User $user): void
    {
        // Hasher le mot de passe
        $hashedPassword = $this->passwordHasher->hashPassword(
            $user,
            $plainTextPassword
        );

        // Stoker le mot de passe hashé dans le nouvel objet Passenger
        $user->setPassword($hashedPassword);
    }
}
