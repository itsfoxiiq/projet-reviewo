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

    public function store(
        string $titre,
        string $contenu,
        int $note,
        int $idUser
    ): int {
        if (trim($titre) === '' || trim($contenu) === '' || $idUser <= 0) {
            throw new InvalidArgumentException("Données invalides.");
        }

        $critique = new Critique($titre, $contenu, $note, $idUser);

        return $this->repository->create($critique);
    }

    public function update(
        int $id,
        string $titre,
        string $contenu,
        int $note,
        int $idUser
    ): bool {
        if ($id <= 0 || trim($titre) === '' || trim($contenu) === '' || $idUser <= 0) {
            throw new InvalidArgumentException("Données invalides.");
        }

        $critique = new Critique($titre, $contenu, $note, $idUser, $id);

        return $this->repository->update($critique);
    }

    public function delete(int $id, int $idUser): bool
    {
        if ($id <= 0 || $idUser <= 0) {
            throw new InvalidArgumentException("Identifiants invalides.");
        }

        return $this->repository->delete($id, $idUser);
    }
}