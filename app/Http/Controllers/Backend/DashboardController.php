<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Beasiswa;
use App\Models\Kriteria;
use App\Models\Mahasiswa;
use App\Models\Subkriteria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user()->name;
        $mahasiswas = Mahasiswa::count();
        $kriterias = Kriteria::count();
        $subkriterias = Subkriteria::count();
        $beasiswas = Beasiswa::count();
        return view('backend.dashboard', \compact('user', 'mahasiswas', 'kriterias', 'subkriterias', 'beasiswas'));
    }
}
