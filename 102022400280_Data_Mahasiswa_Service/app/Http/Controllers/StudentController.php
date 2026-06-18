<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;

class StudentController extends Controller
{
    public function index()
    {
        return Student::all();
    }

    public function show($id)
    {
        return Student::find($id);
    }

    public function validateQuota(Request $request)
    {
        $student = Student::where('nim', $request->nim)->first();

        if (!$student) {
            return response()->json([
                'message' => 'Mahasiswa tidak ditemukan'
            ], 404);
        }

        if ($student->status != 'Aktif') {
            return response()->json([
                'message' => 'Mahasiswa tidak aktif'
            ], 400);
        }

        if ($request->sks > $student->max_sks) {
            return response()->json([
                'eligible' => false,
                'message' => 'Kuota SKS tidak mencukupi'
            ]);
        }

        return response()->json([
            'eligible' => true,
            'max_sks' => $student->max_sks
        ]);
    }
}