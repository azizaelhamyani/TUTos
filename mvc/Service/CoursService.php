<?php

declare(strict_types=1);

require_once __DIR__ . '/BaseService.php';
require_once __DIR__ . '/../Model/classes/Cours.php';

class CoursService extends BaseService
{
    private ?Cours $cours;

    public function __construct(?Cours $cours = null)
    {
        $this->cours = $cours;
    }

    /**
     * @return array{id: int, titre: string, description: string}
     */
    public function addCours(string $titre, string $description): array
    {
        $titre = $this->validateRequiredText($titre, 'titre');
        $description = $this->validateRequiredText($description, 'description');

        if (preg_match_all('/./us', $titre) > 100) {
            throw new InvalidArgumentException('Le titre ne peut pas dépasser 100 caractères.');
        }

        $cours = $this->getCours();
        $cours->setTitre($titre);
        $cours->setDescription($description);
        $id_cours = $cours->addCours($cours->getTitre(), $cours->getDescription());

        return ['id' => $id_cours, 'titre' => $cours->getTitre(), 'description' => $cours->getDescription()];
    }

    /**
     * @return array<int, array{id: int, titre: string, description: string}>
     */
    public function getAllCours(): array
    {
        return $this->getCours()->getAllCours();
    }

    private function getCours(): Cours
    {
        if ($this->cours === null) {
            $this->cours = new Cours();
        }

        return $this->cours;
    }
}