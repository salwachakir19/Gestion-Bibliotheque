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
public function updateLivre($id, $data)
{
    $livre = Livre::find($id);

    if (!$livre) {
        return null;
    }

    $livre->update($data);

    return $livre;
}
public function deleteLivre($id)
{
    $livre = Livre::find($id);

    if (!$livre) {
        return false;
    }

    $livre->delete();

    return true;
}
    
}
