<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Http\Resources\StudentResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::latest()->get(); // Mengambil semua data
        // Urutan: status (true/false), pesan, data
        return new StudentResource(true, 'List Data Students', $students);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nim'     => 'required|unique:students',
            'name'    => 'required',
            'email'   => 'required|email|unique:students',
            'address' => 'nullable',
            'phone'   => 'nullable',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi Gagal',
                'errors'  => $validator->errors()
            ], 422);
        }

        $student = Student::create($request->all());

        // Urutan: status (true/false), pesan, data
        return new StudentResource(true, 'Student Successfully Added', $student);
    }

    public function show($id)
    {
        $student = Student::find($id);

        if (!$student) {
            return response()->json([
                'success' => false,
                'message' => 'Student Not Found',
            ], 404);
        }

        return new StudentResource(true, 'Detail Data Student', $student);
    }

    public function update(Request $request, $id)
    {
        $student = Student::find($id);

        if (!$student) {
            return response()->json(['success' => false, 'message' => 'Student Not Found'], 404);
        }

        $validator = Validator::make($request->all(), [
            'nim'     => 'sometimes|required|unique:students,nim,' . $id,
            'name'    => 'sometimes|required',
            'email'   => 'sometimes|required|email|unique:students,email,' . $id,
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $student->update($request->all());

        return new StudentResource(true, 'Student Successfully Updated', $student);
    }

    public function destroy($id)
    {
        $student = Student::find($id);

        if (!$student) {
            return response()->json(['success' => false, 'message' => 'Student Not Found'], 404);
        }

        $student->delete();

        return new StudentResource(true, 'Student Successfully Deleted', null);
    }
}