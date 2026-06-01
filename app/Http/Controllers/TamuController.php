<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tamu;

class TamuController extends Controller
{
    public function store(Request $request)
    {
        Tamu::create([
            'nama' => $request->nama,
            'email' => $request->email,
            'no_hp' => $request->no_hp,
            'institusi' => $request->institusi,
            'divisi' => $request->divisi,
            'pejabat' => $request->pejabat,
            'keperluan' => $request->keperluan,
            'tanggal' => now(),
        ]);

        return redirect('/tamu')->with('success', 'Data berhasil disimpan!');
    }
}