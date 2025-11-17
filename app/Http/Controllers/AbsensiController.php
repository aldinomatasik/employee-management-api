<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Absensi;

class AbsensiController extends Controller
{
    // Get all attendance records
    public function index() {
        $absensi = Absensi::with(['karyawan' => function($query) {
            $query->select('id', 'nama_lengkap', 'email');
        }])->get(); // Termasuk data karyawan
        return response()->json($absensi);
    }

    // Get attendance record by id
    public function show($id) {
        $absensi = Absensi::with('karyawan')->find($id);
        if ($absensi) {
            return response()->json($absensi);
        } else {
            return response()->json(['message' => 'Absensi not found'], 404);
        }
    }

    // Create new attendance record
    public function store(Request $request) {
        $this->validate($request, [
            'karyawan_id' => 'required|integer',
            'tanggal' => 'required|date',
            'waktu_masuk' => 'nullable|date_format:H:i:s',
            'waktu_keluar' => 'nullable|date_format:H:i:s',
            'status_absensi' => 'required|in:hadir,izin,sakit,alpha'
        ]);

        $absensi = Absensi::create($request->all());
        return response()->json($absensi, 201);
    }

// Update attendance record
    public function update(Request $request, $id) {
        $absensi = Absensi::find($id);

        if ($absensi) {
            $this->validate($request, [
                'karyawan_id' => 'required|integer',
                'tanggal' => 'required|date',
                'waktu_masuk' => 'required|date_format:H:i:s',
                'waktu_keluar' => 'nullable|date_format:H:i:s',
                'status_absensi' => 'required|in:hadir,izin,sakit,alpha'
            ]);

            $absensi->update($request->all());
            return response()->json($absensi, 200);
        } else {
            return response()->json(['message' => 'Absensi not found'], 404);
        }
    }

// Delete attendance record
    public function destroy($id) {
        $absensi = Absensi::find($id);

        if ($absensi) {
            $absensi->delete();
            return response()->json(['message' => 'Absensi deleted successfully']);
        } else {
            return response()->json(['message' => 'Absensi not found'], 404);
        }
    }
}