<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Kriteria;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class KriteriaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $kriterias = Kriteria::orderBy('kode', 'ASC')->get();
        return view('backend.kriteria.index', \compact('kriterias'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.kriteria.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode' => 'required|unique:kriteria',
            'nama' => 'required',
            'nilai' => 'required',
            'keterangan' => 'required',
        ]);
        try {
            Kriteria::create($validated);
            Alert::toast('Kriteria created successfully!', 'success');
            return \redirect()->back();
        } catch (\Throwable $th) {
            Alert::toast($th->getMessage(), 'error');
            return \redirect()->back();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $kriteria = Kriteria::findOrFail($id);
        return view('backend.kriteria.edit', \compact('kriteria'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $kriteria = Kriteria::findOrFail($id);
        $validated = $request->validate([
            'kode' => 'required|unique:kriteria,kode,' . $kriteria->id,
            'nama' => 'required',
            'nilai' => 'required',
            'keterangan' => 'required',
        ]);
        try {
            $kriteria->update($validated);
            Alert::toast('Kriteria updated successfully!', 'success');
            return \redirect()->back();
        } catch (\Throwable $th) {
            Alert::toast($th->getMessage(), 'error');
            return \redirect()->back();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $kriteria = Kriteria::findOrFail($id);
        $kriteria->delete();
        Alert::toast('Kriteria deleted successfully!', 'success');
        return \redirect()->back();
    }

    public function calculateBWM()
    {
        $kriterias = Kriteria::orderBy('kode', 'ASC')->get();

        try {
            // Hitung total nilai untuk setiap kriteria
            // $totalValues = [];
            // foreach ($kriterias as $kriteria) {
            //     $totalValues[$kriteria->id] = Kriteria::where('kode', $kriteria->kode)->sum('nilai');
            // }
            //
            // // Hitung bobot kriteria menggunakan BWM
            // $bobotKriteria = [];
            // foreach ($kriterias as $kriteria) {
            //     $bobotKriteria[$kriteria->id] = 0;
            //     foreach ($kriterias as $c) {
            //         $bobotKriteria[$kriteria->id] += $totalValues[$c->id] / $totalValues[$kriteria->id];
            //     }
            //     $bobotKriteria[$kriteria->id] = 1 / $bobotKriteria[$kriteria->id];
            // }
            //
            // // Simpan bobot kriteria ke database
            // foreach ($kriterias as $kriteria) {
            //     $kriteria->bobot = $bobotKriteria[$kriteria->id];
            //     $kriteria->save();
            // }

            // Ambil kriteria dari database
            $kriterias = Kriteria::orderBy('kode', 'ASC')->get();

            // Tentukan Best dan Worst
            $best = $kriterias->max('nilai'); // Kriteria dengan nilai tertinggi
            $worst = $kriterias->min('nilai'); // Kriteria dengan nilai terendah

            // Tentukan Best dan Worst
            $best = $kriterias->max('nilai'); // Kriteria dengan nilai tertinggi
            $worst = $kriterias->min('nilai'); // Kriteria dengan nilai terendah

            // Hitung B (Best-to-Others)
            $bValues = $kriterias->mapWithKeys(function ($kriteria) use ($best) {
                return [$kriteria->kode => $best / $kriteria->nilai];
            });

            // Hitung W (Others-to-Worst)
            $wValues = $kriterias->mapWithKeys(function ($kriteria) use ($worst) {
                return [$kriteria->kode => $kriteria->nilai / $worst];
            });

            // Proses Perhitungan Min-Max, Selisih dan Pembobotan
            $minMaxValues = [];
            $selisihTotal = 0;
            foreach ($kriterias as $kriteria) {
                $bValue = $bValues[$kriteria->kode];
                $wValue = $wValues[$kriteria->kode];

                // Menghitung MIN
                $min = abs((1 / (1 / $bValue)) - $bValue);

                // Menghitung MAX
                $max = abs((($worst / $bValue) / $worst) - $wValue);

                // Selisih (MAX - MIN)
                $selisih = abs($max - $min);
                $selisihTotal += $selisih;

                $minMaxValues[$kriteria->kode] = [
                    'min' => $min,
                    'max' => $max,
                    'selisih' => $selisih,
                ];
            }

            // Menghitung Bobot untuk setiap Kriteria
            $bobotValues = [];
            foreach ($minMaxValues as $kode => $data) {
                $bobotValues[$kode] = $data['selisih'] / $selisihTotal;
            }

            // Simpan atau update bobot ke dalam database
            foreach ($bobotValues as $kode => $bobot) {
                // Cari kriteria berdasarkan kode
                $kriteria = Kriteria::where('kode', $kode)->first();
                // Jika kriteria ditemukan, update bobot
                if ($kriteria) {
                    $kriteria->bobot = $bobot; // Set nilai bobot
                    $kriteria->save();        // Simpan perubahan ke database
                }
            }

            Alert::toast('Perhitungan Successfully!', 'success');
            return \redirect()->back();
        } catch (\Throwable $th) {
            Alert::toast($th->getMessage(), 'error');
            return \redirect()->back();
        }
    }
}
