<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;

class StudentController extends Controller
{
    public function create()
    {
        return view('components.form');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'nim' => 'required',
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);

        Student::create([
            'nama' => $request->nama,
            'nim' => $request->nim,
            'email' => $request->email,
            'password' => bcrypt($request->password),
        ]);

        return redirect()->route('students.index');
    }

    public function index()
    {
        $students = \App\Models\Student::all();
        return view('table', compact('students'));
    }
}
