<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\Manager;
use Carbon\Carbon;

class ProjectController extends Controller
{
   
    public function create() {
        $managers = Manager::all();
        return view('projects.create', compact('managers'));
    }

    public function store(Request $request) {
        $request->validate([
            'title' => 'required|string|max:255',
            'manager_id' => 'required|exists:managers,id',
            'deadline' => 'required',
        ]);

        try {
            $deadline = Carbon::createFromFormat('d.m.Y', $request->deadline)->format('Y-m-d');
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['deadline' => 'Неверный формат даты'])->withInput();
        }

        Project::create([
            'title' => $request->title,
            'manager_id' => $request->manager_id,
            'deadline' => $deadline,
        ]);

        return redirect()->route('projects.create')->with('success', 'Project saved successfully!');
    }

    public function overdue() {
        $overdueProjects = Project::where('deadline', '<', now())->get();
        return view('projects.overdue', compact('overdueProjects'));
    }


    public function edit(Project $project) {
        $managers = Manager::all();
        return view('projects.edit', compact('project', 'managers'));
    }

    public function update(Request $request, Project $project) {
        $request->validate([
            'title' => 'required|string|max:255',
            'manager_id' => 'required|exists:managers,id',
            'deadline' => 'required',
        ]);

        try {
            $deadline = Carbon::createFromFormat('d.m.Y', $request->deadline)->format('Y-m-d');
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['deadline' => 'Неверный формат даты'])->withInput();
        }

        $project->update([
            'title' => $request->title,
            'manager_id' => $request->manager_id,
            'deadline' => $deadline,
        ]);

        return redirect()->route('projects.overdue')->with('success', 'Project updated successfully!');
    }

  
    public function destroy(Project $project) {
        $project->delete();
        return redirect()->route('projects.overdue')->with('success', 'Project deleted successfully!');
    }
}
