<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TukangPangkas;

class LandingController extends Controller
{
    public function index()
    {
        $tukangs = TukangPangkas::where('status', 'Aktif')->get(); // Ambil tukang yang aktif
        return view('landing', compact('tukangs')); // Kirim ke landing.blade.php
    }
}
