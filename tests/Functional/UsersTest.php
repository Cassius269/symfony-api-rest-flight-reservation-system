<?php

namespace App\Tests\Functional;

use App\Factory\AdminFactory;
use App\Tests\AbstractTest;
use Zenstruck\Foundry\Test\Factories;
use Zenstruck\Foundry\Test\ResetDatabase;

// UsersTest.php
final class UsersTest extends AbstractTest
{
    use ResetDatabase;
    use Factories;

    public function test_admin_resource(): void
    {
        $token = $this->getToken([
            'email' => 'admin@example.com',
            'password' => '$3cr3t',
        ]);

        $this->createClientWithCredentials($token)
            ->request('GET', '/api/me');

        $this->assertResponseIsSuccessful();
        $this->assertJsonContains([
            'role' => 'ROLE_ADMIN',
        ]);
    }

    public function test_login_as_user(): void
    {
        // Créer un user normal
        AdminFactory::createOne([
            'email' => 'user@example.com',
            'password' => '$3cr3t',
            'roles' => ['ROLE_USER'],
        ]);

        // Authentifier l'utilisateur en générant en token si authentification réussie
        $token = $this->getToken([
            'email' => 'user@example.com',
            'password' => '$3cr3t',
        ]);

        $response = $this->createClientWithCredentials($token)
            ->request('POST', '/api/flights', [
                'json' => [],
            ]);

        $this->assertJsonContains([
            'description' => 'Accès interdit car vous n\'êtes pas admin',
        ]);
        $this->assertResponseStatusCodeSame(403);
    }
}
