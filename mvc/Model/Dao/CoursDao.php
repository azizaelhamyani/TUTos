<?php
declare(strict_types=1);

require_once __DIR__ .'/BaseDao.php';

class CoursDao extends BaseDao{
    public function addCours(string $titre,string $description): int {
        $statement =$this->pdo->prepare('INSERT INTO cours (titre,description) VALUES(:titre , :description)');
        $statement->execute(['titre'=>$titre,
        'description' => $description
        ]);
        return (int) $this->pdo->lastInsertId();
    }

    /**
     * @return array<int, array{id_cours: int, titre: string, description: string}>
     */
    public function getAllCours(): array
    {
        $statement = $this->pdo->query('SELECT id_cours, titre, description FROM cours ORDER BY id_cours ASC');

        return array_map(
            static fn(array $cours): array => [
                'id_cours' => (int) $cours['id_cours'],
                'titre' => (string) $cours['titre'],
                'description' => (string) $cours['description']
            ],
            $statement->fetchAll()
        );
    }

}