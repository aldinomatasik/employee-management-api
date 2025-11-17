<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Gaji;

class GajiController extends Controller
{
    // Get all salary records
    public function index() {
        $gaji = Gaji::with('karyawan')->get(); // Termasuk data karyawan
        return response()->json($gaji);
    }

    // Get salary record by id
    public function show($id) {
        $gaji = Gaji::with('karyawan')->find($id);
        if ($gaji) {
            return response()->json($gaji);
        } else {
            return response()->json(['message' => 'Gaji not found'], 404);
        }
    }

    // Create new salary record
    public function store(Request $request) {
        $this->validate($request, [
            'karyawan_id' => 'required|integer',
            'bulan' => 'required|string|max:10',
            'gaji_pokok' => 'required|numeric',
            'tunjangan' => 'nullable|numeric',
            'potongan' => 'nullable|numeric',
            'total_gaji' => 'required|numeric'
        ]);

        $gaji = Gaji::create($request->all());
        return response()->json($gaji, 201);
    }
// Update salary record
    public function update(Request $request, $id) {
        $gaji = Gaji::find($id);

        if ($gaji) {
            $this->validate($request, [
                'karyawan_id' => 'required|integer',
                'bulan' => 'required|string|max:10',
                'gaji_pokok' => 'required|numeric',
                'tunjangan' => 'nullable|numeric',
                'potongan' => 'nullable|numeric',
                'total_gaji' => 'required|numeric'
            ]);

            $gaji->update($request->all());
            return response()->json($gaji, 200);
        } else {
            return response()->json(['message' => 'Gaji not found'], 404);
        }
    }

// Delete salary record
    public function destroy($id) {
        $gaji = Gaji::find($id);

        if ($gaji) {
            $gaji->delete();
            return response()->json(['message' => 'Gaji deleted successfully']);
        } else {
            return response()->json(['message' => 'Gaji not found'], 404);
        }
    }
}
