<?php

declare(strict_types=1);

namespace App\Models;

class Critique
{
    private ?int $id;
    private string $titre;
    private string $contenu;
    private int $note;
    private string $dateCreation;
    private int $idUser;
    private int $idJeu;

    public function __construct(
        string $titre,
        string $contenu,
        int $note,
        int $idUser,
        int $idJeu,
        ?int $id = null,
        ?string $dateCreation = null
    ) {
        $this->id = $id;
        $this->titre = $titre;
        $this->contenu = $contenu;
        $this->note = $note;
        $this->idUser = $idUser;
        $this->idJeu = $idJeu;
        $this->dateCreation = $dateCreation ?? date('Y-m-d H:i:s');
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitre(): string
    {
        return $this->titre;
    }

    public function getContenu(): string
    {
        return $this->contenu;
    }

    public function getNote(): int
    {
        return $this->note;
    }

    public function getDateCreation(): string
    {
        return $this->dateCreation;
    }

    public function getIdUser(): int
    {
        return $this->idUser;
    }

    public function getIdJeu(): int
    {
        return $this->idJeu;
    }
}