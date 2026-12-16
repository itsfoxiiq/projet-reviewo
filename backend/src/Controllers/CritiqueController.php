<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Critique;
use App\Repositories\CritiqueRepository;
use InvalidArgumentException;

class CritiqueController
{
    private CritiqueRepository $repository;

    public function __construct(CritiqueRepository $repository)
    {
        $this->repository = $repository;
    }

    public function index(): array
    {
        return $this->repository->findAll();
    }

    public function show(int $id): ?array
    {
        if ($id <= 0) {
            throw new InvalidArgumentException("Identifiant invalide.");
        }

        return $this->repository->findById($id);
    }
    public function findByUser(int $idUser): array
    {
        if ($idUser <= 0) {
            throw new InvalidArgumentException("Identifiant utilisateur invalide.");
        }

        return $this->repository->findByUser($idUser);
    }

    public function store(
        string $titre,
        string $contenu,
        int $note,
        int $idUser,
        int $idJeu,
        string $role
    ): int {
        if (!in_array($role,['utilisateur', 'critique', 'admin'], true)) {
            throw new InvalidArgumentException("Vous n'avez pas le droit de publier une critique.");
        }

        [$titre, $contenu] = $this->validate($titre, $contenu, $note);

        if ($idUser <= 0) {
            throw new InvalidArgumentException("Utilisateur invalide.");
        }

        if ($idJeu <= 0) {
            throw new InvalidArgumentException("Jeu invalide.");
        }

        $critique = new Critique(
            $titre,
            $contenu,
            $note,
            $idUser,
            $idJeu
        );

        return $this->repository->create($critique);
    }

    public function update(
        int $id,
        string $titre,
        string $contenu,
        int $note,
        int $idUser,
        int $idJeu,
        string $role
    ): bool {
        if ($id <= 0) {
            throw new InvalidArgumentException("Identifiant invalide.");
        }

        if (!in_array($role, ['utilisateur', 'critique', 'admin'], true)) {
            throw new InvalidArgumentException("Vous n'avez pas le droit de modifier une critique.");
        }

        [$titre, $contenu] = $this->validate($titre, $contenu, $note);

        if ($idUser <= 0) {
            throw new InvalidArgumentException("Utilisateur invalide.");
        }

        if ($idJeu <= 0) {
            throw new InvalidArgumentException("Jeu invalide.");
        }

        $critique = new Critique(
            $titre,
            $contenu,
            $note,
            $idUser,
            $idJeu,
            $id
        );

        return $this->repository->update(
            $critique,
            $role !== 'admin'
        );
    }
    public function delete(
        int $id,
        int $idUser,
        string $role
    ): bool {
        if ($id <= 0) {
            throw new InvalidArgumentException("Identifiant de critique invalide.");
        }

        if (!in_array($role, ['utilisateur', 'critique', 'admin'], true)) {
            throw new InvalidArgumentException("Vous n'avez pas le droit de supprimer une critique.");
        }

        if ($idUser <= 0) {
            throw new InvalidArgumentException("Utilisateur invalide.");
        }

        return $this->repository->delete(
            $id,
            $idUser,
            $role !== 'admin'
        );
    }
    private function validate(
        string $titre,
        string $contenu,
        int $note
    ): array {
        $titre = trim($titre);
        $contenu = trim($contenu);

        if ($titre === '') {
            throw new InvalidArgumentException("Le titre est obligatoire.");
        }

        if (strlen($titre) > 150) {
            throw new InvalidArgumentException("Le titre ne doit pas dépasser 150 caractères.");
        }

        if (strlen($contenu) < 20) {
            throw new InvalidArgumentException("La critique doit faire au moins 20 caractères.");
        }

        if ($note < 0 || $note > 10) {
            throw new InvalidArgumentException("La note doit être comprise entre 0 et 10.");
        }

        return [$titre, $contenu];
    }
}