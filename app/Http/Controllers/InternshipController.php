<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Internship;
use Illuminate\Http\Request;

class InternshipController extends Controller
{
    public function index()
    {
        $internships = Internship::with('company')->latest()->paginate(10);
        return view('internships.index', compact('internships'));
    }

    public function print()
    {
        $internships = Internship::with('company')->latest()->get();
        return view('internships.print', compact('internships'));
    }

    public function create()
    {
        $companies = Company::orderBy('name')->get();
        return view('internships.form', ['internship' => new Internship(), 'companies' => $companies]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'company_id' => 'required|exists:companies,id',
            'title' => 'required|max:255',
            'description' => 'nullable|max:2000',
            'location' => 'nullable|max:255',
            'status' => 'required|in:open,closed',
        ]);

        Internship::create($data);

        return redirect()->route('internships.index')->with('success', 'Lowongan magang berhasil ditambahkan.');
    }

    public function edit(Internship $internship)
    {
        $companies = Company::orderBy('name')->get();
        return view('internships.form', compact('internship', 'companies'));
    }

    public function update(Request $request, Internship $internship)
    {
        $data = $request->validate([
            'company_id' => 'required|exists:companies,id',
            'title' => 'required|max:255',
            'description' => 'nullable|max:2000',
            'location' => 'nullable|max:255',
            'status' => 'required|in:open,closed',
        ]);

        $internship->update($data);

        return redirect()->route('internships.index')->with('success', 'Lowongan magang berhasil diperbarui.');
    }

    public function destroy(Internship $internship)
    {
        $internship->delete();
        return redirect()->route('internships.index')->with('success', 'Lowongan magang berhasil dihapus.');
    }
}
