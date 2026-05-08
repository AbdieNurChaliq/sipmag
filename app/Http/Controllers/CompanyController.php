<?php

namespace App\Http\Controllers;

use App\Models\Company;
use Illuminate\Http\Request;

class CompanyController extends Controller
{
    public function index()
    {
        $companies = Company::latest()->paginate(10);
        return view('companies.index', compact('companies'));
    }

    public function print()
    {
        $companies = Company::latest()->get();
        return view('companies.print', compact('companies'));
    }

    public function create()
    {
        return view('companies.form', ['company' => new Company()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|max:255',
            'industry' => 'nullable|max:255',
            'location' => 'nullable|max:255',
            'contact_person' => 'nullable|max:255',
            'contact_email' => 'nullable|email|max:255',
        ]);

        Company::create($data);

        return redirect()->route('companies.index')->with('success', 'Perusahaan berhasil ditambahkan.');
    }

    public function edit(Company $company)
    {
        return view('companies.form', compact('company'));
    }

    public function update(Request $request, Company $company)
    {
        $data = $request->validate([
            'name' => 'required|max:255',
            'industry' => 'nullable|max:255',
            'location' => 'nullable|max:255',
            'contact_person' => 'nullable|max:255',
            'contact_email' => 'nullable|email|max:255',
        ]);

        $company->update($data);

        return redirect()->route('companies.index')->with('success', 'Data perusahaan berhasil diperbarui.');
    }

    public function destroy(Company $company)
    {
        $company->delete();
        return redirect()->route('companies.index')->with('success', 'Perusahaan berhasil dihapus.');
    }
}
