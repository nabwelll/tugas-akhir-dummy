<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project; // <--- Ini penting biar kenal Database

class ProjectController extends Controller
{
    public function index()
    {
        // Ambil data milik user yang login
        $projects = Project::where('user_id', auth()->id())->get();
        
        // Kirim data ke tampilan (compact)
        return view('projects.index', compact('projects'));
    }

    public function create()
    {
        return view('projects.create');
    }

    public function store(Request $request)
    {
        // Validasi
        $request->validate([
            'title' => 'required|max:255',
            'type' => 'required',
            'description' => 'nullable',
        ]);

        // Simpan
        Project::create([
            'user_id' => auth()->id(),
            'title' => $request->title,
            'type' => $request->type,
            'description' => $request->description,
            'status' => 'draft',
        ]);

        return redirect()->route('projects.index');
    }

    // 4. Menampilkan Form Edit (dengan data lama)
    public function edit(Project $project)
    {
        // Pastikan yang mau diedit adalah milik user sendiri (Keamanan)
        if ($project->user_id !== auth()->id()) {
            abort(403);
        }

        return view('projects.edit', compact('project'));
    }

    // 5. Menyimpan Perubahan (Update)
    public function update(Request $request, Project $project)
    {
        // Pastikan yang update pemilik asli
        if ($project->user_id !== auth()->id()) {
            abort(403);
        }

        $request->validate([
            'title' => 'required|max:255',
            'type' => 'required',
            'description' => 'nullable',
        ]);

        $project->update([
            'title' => $request->title,
            'type' => $request->type,
            'description' => $request->description,
        ]);

        return redirect()->route('projects.index');
    }

    // 6. Menghapus Data (Delete)
    public function destroy(Project $project)
    {
        // Pastikan yang hapus pemilik asli
        if ($project->user_id !== auth()->id()) {
            abort(403);
        }

        $project->delete();

        return redirect()->route('projects.index');
    }
}