<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::latest()->paginate(10);
        return view('students.index', compact('students'));
    }

    public function print()
    {
        $students = Student::latest()->get();
        return view('students.print', compact('students'));
    }

    public function create()
    {
        return view('students.form', ['student' => new Student()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'student_number' => 'required|unique:students,student_number|max:50',
            'name' => 'required|max:255',
            'email' => 'required|email|unique:students,email',
            'major' => 'nullable|max:255',
            'phone' => 'nullable|max:50',
        ]);

        Student::create($data);

        return redirect()->route('students.index')->with('success', 'Mahasiswa berhasil ditambahkan.');
    }

    public function edit(Student $student)
    {
        return view('students.form', compact('student'));
    }

    public function update(Request $request, Student $student)
    {
        $data = $request->validate([
            'student_number' => 'required|max:50|unique:students,student_number,' . $student->id,
            'name' => 'required|max:255',
            'email' => 'required|email|unique:students,email,' . $student->id,
            'major' => 'nullable|max:255',
            'phone' => 'nullable|max:50',
        ]);

        $student->update($data);

        return redirect()->route('students.index')->with('success', 'Data mahasiswa berhasil diperbarui.');
    }

    public function destroy(Student $student)
    {
        $student->delete();
        return redirect()->route('students.index')->with('success', 'Mahasiswa berhasil dihapus.');
    }
}
