<?php

namespace App\Services;

use App\Models\Livre;
use App\DTOs\Livre\CreateLivreDTO;
use App\DTOs\Livre\UpdateLivreDTO;

class LivreService
{
    public function getAllLivres()
    {
        return Livre::select(
            'id',
            'titre',
            'auteur',
            'prix',
            'quantite'
        )->get();
    }

    public function getLivreById($id)
    {
        return Livre::select(
            'id',
            'titre',
            'auteur',
            'prix',
            'quantite'
        )->find($id);
    }

    public function createLivre(CreateLivreDTO $data)
{
    $livre = Livre::create($data->toArray());

    return $livre->only([
        'id',
        'titre',
        'auteur',
        'prix',
        'quantite'
    ]);
}

public function updateLivre(Livre $livre, UpdateLivreDTO $data)
{
    $livre->update($data->toArray());

    return $livre->only([
        'id',
        'titre',
        'auteur',
        'prix',
        'quantite'
    ]);
}

public function deleteLivre(Livre $livre)
{
    return $livre->delete();
}
}