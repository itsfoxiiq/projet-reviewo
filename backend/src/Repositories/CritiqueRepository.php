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
        $sql = "INSERT INTO critiques
                (titre, contenu, note, date_creation, id_user, id_jeu)
                VALUES
                (:titre, :contenu, :note, :date_creation, :id_user, :id_jeu)";

        $statement = $this->pdo->prepare($sql);

        $statement->execute([
            'titre' => $critique->getTitre(),
            'contenu' => $critique->getContenu(),
            'note' => $critique->getNote(),
            'date_creation' => $critique->getDateCreation(),
            'id_user' => $critique->getIdUser(),
            'id_jeu' => $critique->getIdJeu()
        ]);

        return (int) $this->pdo->lastInsertId();
    }
    public function findAll(?int $idJeu = null, string $tri = 'recentes'): array
    {
        $ordres = [
            'recentes' => 'c.date_creation DESC',
            'note' => 'c.note DESC, c.date_creation DESC',
            'likes' => 'nb_likes DESC, c.date_creation DESC'
        ];

        $ordre = $ordres[$tri] ?? $ordres['recentes'];

        $sql = "SELECT c.*,
                       u.pseudo,
                       u.role,
                       j.nom AS nom_jeu,
                       (SELECT COUNT(*) FROM likes l
                        WHERE l.id_critique = c.id) AS nb_likes
            FROM critiques c
            JOIN users u ON u.id = c.id_user
            JOIN jeux j ON j.id = c.id_jeu";

        if ($idJeu !== null) {
            $sql .= " WHERE c.id_jeu = :id_jeu";
        }

        $sql .= " ORDER BY " . $ordre;

        $statement = $this->pdo->prepare($sql);
        $statement->execute(
            $idJeu !== null ? ['id_jeu' => $idJeu] : []
        );

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }
    public function findById(int $id): ?array
    {
        $sql = "SELECT c.*,
                       u.pseudo,
                       u.role,
                       j.nom AS nom_jeu,
                       (SELECT COUNT(*) FROM likes l
                       WHERE l.id_critique = c.id) AS nb_likes
                FROM critiques c
                JOIN users u ON u.id = c.id_user
                JOIN jeux j ON j.id = c.id_jeu
                WHERE c.id = :id
                LIMIT 1";

        $statement = $this->pdo->prepare($sql);

        $statement->execute([
            'id' => $id
        ]);

        $critique = $statement->fetch(PDO::FETCH_ASSOC);

        return $critique === false ? null : $critique;
        }

    public function findByUser(int $idUser): array
    {
        $sql = "SELECT c.*,
                       u.pseudo,
                       u.role,
                       j.nom AS nom_jeu,
                       (SELECT COUNT(*) FROM likes l
                       WHERE l.id_critique = c.id) AS nb_likes
                FROM critiques c
                JOIN users u ON u.id = c.id_user
                JOIN jeux j ON j.id = c.id_jeu
                WHERE c.id_user = :id_user
                ORDER BY c.date_creation DESC";

        $statement = $this->pdo->prepare($sql);

        $statement->execute([
            'id_user' => $idUser
        ]);

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function update(Critique $critique, bool $ownerOnly = true): bool
    {
        $sql = "UPDATE critiques
                SET titre = :titre,
                    contenu = :contenu,
                    note = :note,
                    id_jeu = :id_jeu
                WHERE id = :id";

        $params = [
            'titre' => $critique->getTitre(),
            'contenu' => $critique->getContenu(),
            'note' => $critique->getNote(),
            'id_jeu' => $critique->getIdJeu(),
            'id' => $critique->getId()
        ];

        if ($ownerOnly) {
            $sql .= " AND id_user = :id_user";
            $params['id_user'] = $critique->getIdUser();
        }

        $statement = $this->pdo->prepare($sql);
        $statement->execute($params);

        return $statement->rowCount() > 0;
    }

    public function delete(int $id, int $idUser, bool $ownerOnly = true): bool
    {
        $sql = "DELETE FROM critiques
                WHERE id = :id";

        $params = [
            'id' => $id
        ];

        if ($ownerOnly) {
            $sql .= " AND id_user = :id_user";
            $params['id_user'] = $idUser;
        }

        $statement = $this->pdo->prepare($sql);
        $statement->execute($params);

        return $statement->rowCount() > 0;
    }
}