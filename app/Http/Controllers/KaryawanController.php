<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Karyawan;

class KaryawanController extends Controller
{
    // Get all employees
    public function index() {
        $karyawan = Karyawan::all();
        return response()->json($karyawan);
    }

    // Get employee by id
    public function show($id) {
        $karyawan = Karyawan::find($id);
        if ($karyawan) {
            return response()->json($karyawan);
        } else {
            return response()->json(['message' => 'Karyawan not found'], 404);
        }
    }

    // Create new employee
    public function store(Request $request) {
        $this->validate($request, [
            'nama_lengkap' => 'required',
            'email' => 'required|email|unique:karyawan',
            'tanggal_masuk' => 'required|date',
            'departemen_id' => 'required|integer',
            'jabatan_id' => 'required|integer'
        ]);

        $karyawan = Karyawan::create($request->all());
        return response()->json($karyawan, 201);
    }

// Update employee
public function update(Request $request, $id) {
    $karyawan = Karyawan::find($id);

    if ($karyawan) {
        $karyawan->update($request->all());
        return response()->json($karyawan, 200);
    } else {
        return response()->json(['message' => 'Karyawan not found'], 404);
    }
}

// Delete employee
public function destroy($id) {
    $karyawan = Karyawan::find($id);

    if ($karyawan) {
        $karyawan->delete();
        return response()->json(['message' => 'Karyawan deleted successfully']);
    } else {
        return response()->json(['message' => 'Karyawan not found'], 404);
    }
}
}