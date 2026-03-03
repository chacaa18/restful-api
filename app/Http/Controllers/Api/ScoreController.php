<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\scores;
use App\Http\Resources\ScoreResource;

class ScoreController extends Controller
{
    public function index()
    {
        $data = Scores::all();
        return response()->json(['success' => true, 'message' => 'Menampilkan Data Score', 'data' => $data], 200);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama' => 'required|string',
            'tugas' => 'required|numeric',
            'uts' => 'required|numeric',
            'uas' => 'required|numeric',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $data = Scores::create($request->all());
        return response()->json(['success' => true, 'message' => 'Data Berhasil Ditambahkan', 'data' => $data], 201);
    }

    public function show(string $id)
    {
        $siswa = Scores::find($id);
        if (!$siswa) {
            return response()->json(['message' => 'Data Tidak Ditemukan'], 404);
        }

        return response()->json(['success' => true, 'data' => $siswa], 200);
    }

    public function update(Request $request, string $id)
    {
        $siswa = Scores::find($id);
        if (!$siswa) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

        $validator = Validator::make($request->all(), [
            'nama' => 'string',
            'tugas' => 'numeric',
            'uts' => 'numeric',
            'uas' => 'numeric'
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $siswa->update($request->all());
        return response()->json(['success' => true, 'message' => 'Data berhasil diupdate', 'data' => $siswa], 200);
    }

    public function destroy(string $id)
    {
        $siswa = Scores::find($id);
        if (!$siswa) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

        $siswa->delete();
        return response()->json(['success' => true, 'message' => 'Data berhasil dihapus'], 200);
    }
}