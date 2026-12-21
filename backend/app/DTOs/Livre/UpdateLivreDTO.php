<?php

namespace App\DTOs\Livre;

class UpdateLivreDTO
{
    public function __construct(
        public ?string $titre = null,
        public ?string $auteur = null,
        public ?float $prix = null,
        public ?int $quantite = null
    ) {
    }

    public function toArray(): array
    {
        return array_filter([
            'titre' => $this->titre,
            'auteur' => $this->auteur,
            'prix' => $this->prix,
            'quantite' => $this->quantite,
        ], fn($value) => $value !== null);
    }
}
