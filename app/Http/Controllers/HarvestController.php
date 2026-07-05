<?php

namespace App\Http\Controllers;

use App\Models\HasilPanen;
use App\Http\Requests\StoreHarvestRequest;
use App\Http\Resources\HarvestResource;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class HarvestController extends Controller
{
    // 1. GET ALL + Filtering & Pagination
    public function index(Request $request)
    {
        $query = HasilPanen::query();

        // Fitur Filtering berdasarkan nama komoditas
        if ($request->has('commodity')) {
            $query->where('nama_komoditas', 'like', '%' . $request->commodity . '%');
        }

        // TUGAS MODUL: Fitur Filter Rentang Tanggal (start_date & end_date)
        if ($request->has('start_date') && $request->has('end_date')) {
            $query->whereBetween('tanggal_panen', [$request->start_date, $request->end_date]);
        }

        // Fitur Pagination (Default 10 data per halaman)
        $harvests = $query->paginate(10);

        return HarvestResource::collection($harvests);
    }

    // 2. POST (Create) + Form Request Validation
    public function store(StoreHarvestRequest $request)
    {
        // Ambil data yang sudah divalidasi
        $validated = $request->validated();

        // Petakan dari input Inggris ke kolom database Indonesia
        $harvest = HasilPanen::create([
            'nama_komoditas' => $validated['commodity_name'],
            'jumlah_kg'       => $validated['weight_kg'], // Pastikan nama kolom DB Anda 'jumlah_kg' (bukan 'berat_kg')
            'tanggal_panen'  => $validated['harvest_date'],
        ]);

        return (new HarvestResource($harvest))
            ->additional(['message' => 'Data panen berhasil dicatat'])
            ->response()
            ->setStatusCode(201); // 201 Created
    } // <--- PERBAIKAN: Ini adalah kurung kurawal yang sebelumnya hilang

    // 3. GET BY ID + Error Handling Manual
    public function show($id)
    {
        try {
            $harvest = HasilPanen::findOrFail($id);
            return new HarvestResource($harvest);
        } catch (ModelNotFoundException $e) {
            // Error Handling: Mengembalikan HTTP Status Code yang tepat (404 Not Found)
            return response()->json([
                'error' => 'Resource tidak ditemukan',
                'message' => 'Data panen dengan ID ' . $id . ' tidak ada di sistem.'
            ], 404);
        }
    }
}