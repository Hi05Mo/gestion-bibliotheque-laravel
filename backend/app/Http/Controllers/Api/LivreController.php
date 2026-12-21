<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\DTOs\Livre\CreateLivreDTO;
use App\DTOs\Livre\UpdateLivreDTO;
use App\Services\LivreService;

class LivreController extends Controller
{
  protected $livreService;

    public function __construct(LivreService $livreService)
    {
        $this->livreService = $livreService;
    }

     public function index()
{
    $livres = $this->livreService->getAllLivres();

    return response()->json($livres, 200);
}

public function show($id)
{
    $livre = $this->livreService->getLivreById($id);

    if (!$livre) {
        return response()->json([
            'message' => 'Livre introuvable'
        ], 404);
    }

    return response()->json($livre, 200);
}

public function store(Request $request)
{
    $validated = $request->validate([
        'titre' => 'required|string',
        'auteur' => 'required|string',
        'prix' => 'required|numeric|min:0',
        'quantite' => 'required|integer|min:0',
    ]);

    $dto = new CreateLivreDTO(
        $validated['titre'],
        $validated['auteur'],
        (float) $validated['prix'],
        (int) $validated['quantite']
    );

    $livre = $this->livreService->createLivre($dto);

    return response()->json([
        'message' => 'Livre ajouté avec succès',
        'data' => $livre
    ], 201);
}

public function update(Request $request, $id)
{
    $livre = $this->livreService->getLivreById($id);

    if (!$livre) {
        return response()->json([
            'message' => 'Livre introuvable'
        ], 404);
    }

    $validated = $request->validate([
        'titre' => 'required|string',
        'auteur' => 'required|string',
        'prix' => 'required|numeric|min:0',
        'quantite' => 'required|integer|min:0',
    ]);

    $dto = new UpdateLivreDTO(
        $validated['titre'],
        $validated['auteur'],
        (float) $validated['prix'],
        (int) $validated['quantite']
    );

    $livre = $this->livreService->updateLivre($livre, $dto);

    return response()->json([
        'message' => 'Livre modifié avec succès',
        'data' => $livre
    ], 200);
}

public function patch(Request $request, $id)
{
    $livre = $this->livreService->getLivreById($id);

    if (!$livre) {
        return response()->json([
            'message' => 'Livre introuvable'
        ], 404);
    }

    $validated = $request->validate([
        'titre' => 'sometimes|required|string',
        'auteur' => 'sometimes|required|string',
        'prix' => 'sometimes|required|numeric|min:0',
        'quantite' => 'sometimes|required|integer|min:0',
    ]);

    $dto = new UpdateLivreDTO(
        $validated['titre'] ?? null,
        $validated['auteur'] ?? null,
        isset($validated['prix']) ? (float) $validated['prix'] : null,
        isset($validated['quantite']) ? (int) $validated['quantite'] : null
    );

    $livre = $this->livreService->updateLivre($livre, $dto);

    return response()->json([
        'message' => 'Livre modifié avec succès',
        'data' => $livre
    ], 200);
}

public function destroy($id)
{
    $livre = $this->livreService->getLivreById($id);

    if (!$livre) {
        return response()->json([
            'message' => 'Livre introuvable'
        ], 404);
    }

    $this->livreService->deleteLivre($livre);

    return response()->json([
        'message' => 'Livre supprimé avec succès'
    ], 200);
}

}
