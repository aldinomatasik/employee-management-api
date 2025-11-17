<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Jabatan;

class JabatanController extends Controller
{
    // Get all positions (jabatan)
    public function index() {
        $jabatan = Jabatan::all();
        return response()->json($jabatan);
    }

    // Get position by id (jabatan)
    public function show($id) {
        $jabatan = Jabatan::find($id);
        if ($jabatan) {
            return response()->json($jabatan);
        } else {
            return response()->json(['message' => 'Jabatan not found'], 404);
        }
    }

    // Create new position (jabatan)
    public function store(Request $request) {
        $this->validate($request, [
            'nama_jabatan' => 'required'
        ]);

        $jabatan = Jabatan::create($request->all());
        return response()->json($jabatan, 201);
    }

// Update position (jabatan)
    public function update(Request $request, $id) {
        $jabatan = Jabatan::find($id);

        if ($jabatan) {
            $jabatan->update($request->all());
            return response()->json($jabatan, 200);
        } else {
            return response()->json(['message' => 'Jabatan not found'], 404);
        }
    }

// Delete position (jabatan)
    public function destroy($id) {
        $jabatan = Jabatan::find($id);

        if ($jabatan) {
            $jabatan->delete();
            return response()->json(['message' => 'Jabatan deleted successfully']);
        } else {
            return response()->json(['message' => 'Jabatan not found'], 404);
        }
    }
}