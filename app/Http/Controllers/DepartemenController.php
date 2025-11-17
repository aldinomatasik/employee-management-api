<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Departemen;

class DepartemenController extends Controller
{
    // Get all departments
    public function index() {
        $departemen = Departemen::all();
        return response()->json($departemen);
    }

    // Get department by id
    public function show($id) {
        $departemen = Departemen::find($id);
        if ($departemen) {
            return response()->json($departemen);
        } else {
            return response()->json(['message' => 'Departemen not found'], 404);
        }
    }

    // Create new department
    public function store(Request $request) {
        $this->validate($request, [
            'nama_departemen' => 'required'
        ]);

        $departemen = Departemen::create($request->all());
        return response()->json($departemen, 201);
    }

// Update department
    public function update(Request $request, $id) {
        $departemen = Departemen::find($id);

        if ($departemen) {
            $departemen->update($request->all());
            return response()->json($departemen, 200);
        } else {
            return response()->json(['message' => 'Departemen not found'], 404);
        }
    }

// Delete department
    public function destroy($id) {
        $departemen = Departemen::find($id);

        if ($departemen) {
            $departemen->delete();
            return response()->json(['message' => 'Departemen deleted successfully']);
        } else {
            return response()->json(['message' => 'Departemen not found'], 404);
        }
    }
}