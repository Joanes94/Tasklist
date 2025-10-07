<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    // 🔹 Liste des tâches de l'utilisateur connecté
    public function index()
    {
        $tasks = Auth::user()->tasks()->latest()->get();
        return view('tasks.index', compact('tasks'));
    }

    // 🔹 Affiche le formulaire de création
    public function create()
    {
        return view('tasks.create');
    }

    // 🔹 Enregistre une nouvelle tâche
    public function store(Request $request)
    {
        $validated = $request->validate([
            'titre' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        Auth::user()->tasks()->create($validated);

        return redirect()->route('tasks.index')->with('success', 'Tâche créée avec succès !');
    }

    // 🔹 Marque une tâche comme terminée
    public function update(Request $request, Task $task)
    {
        $task->update(['statut' => $request->input('statut', 'Terminé')]);
        return redirect()->back()->with('success', 'Statut mis à jour !');
    }

    // 🔹 Supprime une tâche
    public function destroy(Task $task)
    {
        $task->delete();
        return redirect()->back()->with('success', 'Tâche supprimée avec succès !');
    }
}
