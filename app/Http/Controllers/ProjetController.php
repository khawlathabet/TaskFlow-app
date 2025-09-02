<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Projet;

class ProjetController extends Controller
{
    public function getProjetTasks($projetId)
    {
        $tasks=Projet::findOrFail($projetId)->tasks;
        return response()->json($tasks, 200);
    }
}
