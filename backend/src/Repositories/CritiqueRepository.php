<?php

declare(strict_types=1);

namespace App\Repositories;

use PDO;
use App\Models\Critique;

class CritiqueRepository
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }
    public function create(Critique $critique): int
    {
        $sql = "INSERT INTO Critique
                (titre, contenu, note, date_creation, id_user)
                VALUES
                (:titre, :contenu, :note, :date_creation, :id_user)";

        $statement = $this->pdo->prepare($sql);

        $statement->execute([
            'titre' => $critique->getTitre(),
            'contenu' => $critique->getContenu(),
            'note' => $critique->getNote(),
            'date_creation' => $critique->getDateCreation(),
            'id_user' => $critique->getIdUser()
        ]);

        return (int) $this->pdo->lastInsertId();
    }
    public function findAll(): array
    {
        $sql = "SELECT * FROM Critique ORDER BY date_creation DESC";

        $statement = $this->pdo->query($sql);

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    public function update(Critique $critique): bool
    {
        $sql = "UPDATE Critique
                SET titre = :titre,
                    contenu = :contenu,
                    note = :note
                WHERE id = :id AND id_user = :id_user";
        
        $statement = $this ->pdo->prepare($sql);

        return $statement->execute([
            'titre'=> $critique->getTitre(),
            'contenu'=> $critique->getContenu(),
            'note'=> $critique->getNote(),
            'id'=> $critique->getId(),
            'id_user'=> $critique->getIdUser()
        ]);
    }

    public function delete(int $id, int $idUser): bool
    {
        $sql = "DELETE FROM Critique
                WHERE id = :id AND id_user = :id_user";

        $statement = $this->pdo->prepare($sql);

        $statement->execute([
            'id' => $id,
            'id_user' => $idUser
        ]);

        return $statement->rowCount() > 0;
    }

}