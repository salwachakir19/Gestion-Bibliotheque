<?php
namespace App\Http\Controllers;


use App\Services\LivreService;
use App\Http\Resources\LivreResource;
use App\Http\Requests\StoreLivreRequest;
use App\Http\Requests\UpdateLivreRequest;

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

        return LivreResource::collection($livres);
    }
    public function show($id)
{
    $livre = $this->livreService->getLivreById($id);

    if (!$livre) {
        return response()->json([
            'message' => 'Livre introuvable'
        ], 404);
    }

    return new LivreResource($livre);
}
public function store(StoreLivreRequest $request)
{
    $livre = $this->livreService->createLivre($request->validated());

    return response()->json([
        'message' => 'Livre créé avec succès',
        'data' => new LivreResource($livre)
    ], 201);
}
public function update($id, UpdateLivreRequest $request)
{
    $livre = $this->livreService->updateLivre($id, $request->validated());

    if (!$livre) {
        return response()->json([
            'message' => 'Livre introuvable'
        ], 404);
    }

    return response()->json([
        'message' => 'Livre modifié avec succès',
        'data' => new LivreResource($livre)
    ], 200);
}
public function updatePartiel($id, UpdateLivreRequest $request)
{
    $livre = $this->livreService->updateLivre(
        $id,
        $request->validated()
    );

    if (!$livre) {
        return response()->json([
            'message' => 'Livre introuvable'
        ], 404);
    }

    return response()->json([
        'message' => 'Livre modifié partiellement avec succès',
        'data' => new LivreResource($livre)
    ], 200);
}
public function destroy($id)
{
    $deleted = $this->livreService->deleteLivre($id);

    if (!$deleted) {
        return response()->json([
            'message' => 'Livre introuvable'
        ], 404);
    }

    return response()->json([
        'message' => 'Livre supprimé avec succès'
    ], 200);
}
}
