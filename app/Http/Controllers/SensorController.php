<?php

namespace App\Http\Controllers;

use App\Models\Sensor;
use Illuminate\Http\Request;

class SensorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //ambil nilai kekeruhan dari request
        $nilaikekeruhan = $request->nilaikekeruhan;
        
        //nilai status kekeruhan
        if ($nilaikekeruhan <= 20 ){
            $status = 'BERSIH';
        } elseif ($nilaikekeruhan <= 50){
            $status = 'KERUH';
        } else {
            $status = 'KOTOR';
        }
        //simpan nilai ke DB
        Sensor::create([
            'nilai' => $nilaikekeruhan,
            'status' => $status
        ]);
        return response()->json([
            'success' => true,
            'status' => $status
        ]);

    }

    public function bacasensor()
    {
        $sensor = Sensor::latest()->first();    //ambil data sensor paling baru
        return response()->json([
            'nilai' => $sensor->nilai ?? null,
            'status' => $sensor->status ?? "Data tidak tersedia"
        ]);
    }

    //baca status aja (untuk alert)
    public function bacastatus()
    {
        $sensor = Sensor::latest()->first();
        return response()->json([
            'status' => $sensor->status ?? 'Data Tidak Tersedia'
        ]);
    }


    /**
     * Display the specified resource.
     */
    public function show(Sensor $sensor)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Sensor $sensor)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Sensor $sensor)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Sensor $sensor)
    {
        //
    }
}
