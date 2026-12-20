<?php

namespace App\Services;

use App\Models\Livre;

class LivreService
{
    public function getAllLivres()
    {
        return Livre::all();
    }
    public function getLivreById($id)
{
    return Livre::find($id);
}
public function createLivre($data)
{
    return Livre::create($data);
}
    
}
