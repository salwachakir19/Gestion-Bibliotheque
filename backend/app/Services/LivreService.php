<?php

namespace App\Services;

use App\Models\Livre;

class LivreService
{
    public function getAllLivres()
    {
        return Livre::all();
    }
    
}
