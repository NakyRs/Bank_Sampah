<?php

namespace App\Http\Controllers;

use App\Models\Nasabah;

class PeringkatController extends Controller
{
    public function __invoke()
    {
        return view('peringkat', ['nasabahs' => Nasabah::orderByDesc('berat')->get()]);
    }
}
