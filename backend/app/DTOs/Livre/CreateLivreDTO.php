<?php

namespace App\DTOs\Livre;

class CreateLivreDTO
{
    public function __construct(
        public string $titre,
        public string $auteur,
        public float $prix,
        public int $quantite
    ) {
    }

    public function toArray(): array
    {
        return [
            'titre' => $this->titre,
            'auteur' => $this->auteur,
            'prix' => $this->prix,
            'quantite' => $this->quantite,
        ];
    }
}
