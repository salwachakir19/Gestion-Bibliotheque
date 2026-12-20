<?php
namespace App\Http\Controllers;


use App\Services\LivreService;
use App\Http\Resources\LivreResource;
use App\Http\Requests\StoreLivreRequest;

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
}
