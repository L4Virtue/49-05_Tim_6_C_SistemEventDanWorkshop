<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class KursController extends Controller
{
    public function index()
    {
        $response = Http::connectTimeout(30)
            ->timeout(30)
            ->withOptions(['force_ip_resolve' => 'v4'])
            ->get('https://api.frankfurter.dev/v1/latest', [
                'base' => 'USD',
                'symbols' => 'IDR',
            ]);

        $json = $response->json();

        // Langkah 4: Ambil data tunggal dan daftar array dari JSON
        $kursIdr = $json['rates']['IDR'];
        $tanggal = $json['date'];
        $base = $json['base'];
        $rates = $json['rates'];

        return view('kurs', compact('kursIdr', 'tanggal', 'base', 'rates'));
    }
}
