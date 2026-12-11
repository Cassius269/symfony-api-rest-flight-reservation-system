<?php

namespace App\State;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use ApiPlatform\Validator\ValidatorInterface;
use App\Dto\CompanyRequestDto;
use App\Dto\CompanyResponseDto;
use App\Entity\Company;
use App\Repository\CompanyRepository;
use DateTimeImmutable;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpKernel\Exception\UnprocessableEntityHttpException;

/**
 * @implements ProcessorInterface<CompanyRequestDto, CompanyResponseDto>
 */
class InsertCompanyStateProcessor implements ProcessorInterface
{
    public function __construct(
        private readonly CompanyRepository $companyRepository,
        private readonly EntityManagerInterface $entityManager,
        private readonly ValidatorInterface $validator
    ) {
    }

    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = [])
    {
        // dd($data);
        $isExistCompany = $this->companyRepository->findOneBy(
            [
                'name' => $data->name,
                'iataCode' => $data->codeIata,
            ]
        );

        // dd($isExistCompany);
        if ($isExistCompany) {
            throw new UnprocessableEntityHttpException(message: 'Une compagnie similaire existe');
        }

        $company = new Company();
        $company->setName($data->name)
            ->setCreatedAt(new DateTimeImmutable())
            ->setIataCode($data->codeIata);

        // Validation des données avant envoi en base de données
        $this->validator->validate($company); // rechercher les erreurs ne remplissant pas les contraintes de validation des données de l'entité Copilote

        // Si il n'y a pas d'erreur trouvée
        // Envoyer la nouvelle ressource en base de données
        $this->entityManager->persist($company);
        $this->entityManager->flush();

        // Préparer la réponse à retourner au client
        $companyResponseDto = new CompanyResponseDto();
        $companyResponseDto->id = $company->getId();
        $companyResponseDto->name = $company->getName();
        $companyResponseDto->codeIata = $company->getIataCode();

        return $companyResponseDto; // renvoyer le DTO de réponse en cas de succès d'enregistrement de la nouvelle ressource Copilote
    }
}
