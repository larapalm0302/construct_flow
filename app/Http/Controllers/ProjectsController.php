<?php

namespace App\Http\Controllers;

use App\Models\Projects;
use Illuminate\Http\Request;

class ProjectsController extends Controller
{
    /**
     * Display a listing of the projects.
     */
    public function index()
    {
        // Haal de belangrijkste kolommen op inclusief id voor edit links
        $projects = Projects::select('id', 'project_code', 'name')->get();
        
        return view('projects.index', compact('projects'));
    }

    /**
     * Show the form for creating a new project.
     */
    public function create()
    {
        return view('projects.create');
    }

    /**
     * Store a newly created project in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'project_code' => 'required|string|unique:construct,project_code|max:255',
            'name' => 'required|string|max:255',
            'status' => 'required|in:planned,active,on_hold,completed,cancelled',
            'start_date' => 'required|date',
        ]);

        Projects::create([
            'project_code' => $request->project_code,
            'name' => $request->name,
            'status' => $request->status,
            'start_date' => $request->start_date,
        ]);

        return redirect()->route('projects.index')->with('success', 'Project succesvol toegevoegd!');
    }

    /**
     * Show the form for editing the specified project.
     */
    public function edit(Projects $project)
    {
        return view('projects.edit', compact('project'));
    }

    /**
     * Update the specified project in storage.
     */
    public function update(Request $request, Projects $project)
    {
        $request->validate([
            'project_code' => 'required|string|max:255|unique:construct,project_code,' . $project->id,
            'name' => 'required|string|max:255',
            'status' => 'required|in:planned,active,on_hold,completed,cancelled',
            'start_date' => 'required|date',
        ]);

        $project->update([
            'project_code' => $request->project_code,
            'name' => $request->name,
            'status' => $request->status,
            'start_date' => $request->start_date,
        ]);

        return redirect()->route('projects.index')->with('success', 'Project succesvol bijgewerkt!');
    }

    /**
     * Remove the specified project from storage.
     */
    public function destroy(Projects $project)
    {
        $project->delete();
        
        return redirect()->route('projects.index')->with('success', 'Project succesvol verwijderd!');
    }
}