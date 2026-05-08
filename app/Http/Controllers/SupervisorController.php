<?php

namespace App\Http\Controllers;

use App\Models\Supervisor;
use Illuminate\Http\Request;

class SupervisorController extends Controller
{
    public function index()
    {
        $supervisors = Supervisor::latest()->paginate(10);
        return view('supervisors.index', compact('supervisors'));
    }

    public function print()
    {
        $supervisors = Supervisor::latest()->get();
        return view('supervisors.print', compact('supervisors'));
    }

    public function create()
    {
        return view('supervisors.form', ['supervisor' => new Supervisor()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|email|unique:supervisors,email',
            'phone' => 'nullable|max:50',
        ]);

        Supervisor::create($data);

        return redirect()->route('supervisors.index')->with('success', 'Dosen pembimbing berhasil ditambahkan.');
    }

    public function edit(Supervisor $supervisor)
    {
        return view('supervisors.form', compact('supervisor'));
    }

    public function update(Request $request, Supervisor $supervisor)
    {
        $data = $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|email|unique:supervisors,email,' . $supervisor->id,
            'phone' => 'nullable|max:50',
        ]);

        $supervisor->update($data);

        return redirect()->route('supervisors.index')->with('success', 'Data dosen pembimbing berhasil diperbarui.');
    }

    public function destroy(Supervisor $supervisor)
    {
        $supervisor->delete();
        return redirect()->route('supervisors.index')->with('success', 'Dosen pembimbing berhasil dihapus.');
    }
}
