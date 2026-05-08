<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Internship;
use App\Models\Student;
use App\Models\Supervisor;
use Illuminate\Http\Request;

class ApplicationController extends Controller
{
    public function index()
    {
        $applications = Application::with(['student', 'internship.company', 'supervisor'])->latest()->paginate(10);
        return view('applications.index', compact('applications'));
    }

    public function print()
    {
        $applications = Application::with(['student', 'internship.company', 'supervisor'])->latest()->get();
        return view('applications.print', compact('applications'));
    }

    public function create()
    {
        $students = Student::orderBy('name')->get();
        $internships = Internship::with('company')->where('status', 'open')->orderBy('title')->get();
        $supervisors = Supervisor::orderBy('name')->get();
        $application = new Application();

        return view('applications.form', compact('students', 'internships', 'supervisors', 'application'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'student_id' => 'required|exists:students,id',
            'internship_id' => 'required|exists:internships,id',
            'supervisor_id' => 'nullable|exists:supervisors,id',
            'report_path' => 'nullable|max:255',
        ]);

        $data['status'] = 'pending';
        Application::create($data);

        return redirect()->route('applications.index')->with('success', 'Pengajuan magang berhasil dikirim.');
    }

    public function edit(Application $application)
    {
        $students = Student::orderBy('name')->get();
        $internships = Internship::with('company')->orderBy('title')->get();
        $supervisors = Supervisor::orderBy('name')->get();

        return view('applications.form', compact('application', 'students', 'internships', 'supervisors'));
    }

    public function update(Request $request, Application $application)
    {
        $data = $request->validate([
            'student_id' => 'required|exists:students,id',
            'internship_id' => 'required|exists:internships,id',
            'supervisor_id' => 'nullable|exists:supervisors,id',
            'status' => 'required|in:pending,approved,rejected',
            'report_path' => 'nullable|max:255',
        ]);

        $application->update($data);

        return redirect()->route('applications.index')->with('success', 'Status pengajuan berhasil diperbarui.');
    }

    public function destroy(Application $application)
    {
        $application->delete();
        return redirect()->route('applications.index')->with('success', 'Pengajuan magang berhasil dihapus.');
    }
}
