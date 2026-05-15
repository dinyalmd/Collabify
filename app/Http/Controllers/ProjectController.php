<?php

namespace App\Http\Controllers;
use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string',
            'description' => 'required|string',
            'disciplines_needed' => 'required|string',
        ]);

        $project = Project::create([
            'user_id'            => auth()->id(),
            'title'              => $request->title,
            'description'        => $request->description,
            'disciplines_needed' => $request->disciplines_needed,
        ]);

        return response()->json($project, 201);
    }
    public function index()
    {
        // récupérer tous les projets
        $projects = Project::all();
        
        // retourner en JSON
        return response()->json($projects);
    }
    // Laravel cherche automatiquement par id
    public function show(Project $project)
    {
        return response()->json($project);
    }
    // Valide les données
    public function update(Request $request, Project $project)
    {
        $request->validate([
            'title' => 'required|string',
            'description' => 'required|string',
            'disciplines_needed' => 'required|string',
        ]);
        $project->update([
            'title'              => $request->title,
            'description'        => $request->description,
            'disciplines_needed' => $request->disciplines_needed,
        ]);
        return response()->json($project);
    }
    public function destroy(Project $project)
    {
        $project->delete();
        return response()->json(['message' => 'Projet supprimé']);
    }
}
