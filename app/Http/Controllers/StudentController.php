<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;

class StudentController extends Controller
{
    public function index()
    {
        // Show all students
        $students = Student::all();
        return view('students.index', compact('students'));
    }

    public function create()
    {
        // Show the form to add a new student
        return view('students.create');
    }

    public function store(Request $request)
    {
        // Save only allowed fields
        Student::create($request->only(['name', 'email', 'phone']));
        return redirect()->route('students.index');
    }

    public function edit(Student $student)
    {
        // Show the form to edit an existing student
        return view('students.edit', compact('student'));
    }

    public function update(Request $request, Student $student)
    {
        // Update only allowed fields
        $student->update($request->only(['name', 'email', 'phone']));
        return redirect()->route('students.index');
    }

    public function destroy(Student $student)
    {
        // Delete the student
        $student->delete();
        return redirect()->route('students.index');
    }
}
