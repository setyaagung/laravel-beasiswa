<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Beasiswa;
use App\Models\Kriteria;
use App\Models\KriteriaBeasiswa;
use App\Models\Subkriteria;
use App\Models\TahunAjaran;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class BeasiswaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $beasiswas = Beasiswa::orderBy('tahun_ajaran_id', 'DESC')->get();
        return view('backend.beasiswa.index', \compact('beasiswas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $kriterias = Kriteria::orderBy('kode', 'ASC')->get();
        $tahun_ajarans = TahunAjaran::orderBy('tahun_ajaran', 'DESC')->get();
        return view('backend.beasiswa.create', \compact('kriterias', 'tahun_ajarans'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required',
            'tahun_ajaran_id' => 'required|unique:beasiswa',
            'subkriteria_id' => 'nullable|array',
            'subkriteria_id.*' => 'nullable'
        ]);
        try {
            $beasiswa = Beasiswa::create($validated);
            if ($request->subkriteria_id) {
                foreach ($request->subkriteria_id as $index) {
                    if ($index) {
                        $subkriteria = Subkriteria::findOrFail($index);
                        KriteriaBeasiswa::create([
                            'beasiswa_id' => $beasiswa->id,
                            'kriteria_id' => $subkriteria->kriteria_id,
                            'subkriteria_id' => $index,
                        ]);
                    } else {
                        KriteriaBeasiswa::create([
                            'beasiswa_id' => $beasiswa->id,
                            'kriteria_id' => null,
                            'subkriteria_id' => null,
                        ]);
                    }
                }
            } else {
                KriteriaBeasiswa::create([
                    'beasiswa_id' => $beasiswa->id,
                    'kriteria_id' => null,
                    'subkriteria_id' => null,
                ]);
            }
            Alert::toast('Beasiswa created successfully!', 'success');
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
        $beasiswa = Beasiswa::findOrFail($id);
        $kriteria_beasiswas = KriteriaBeasiswa::where('beasiswa_id', $beasiswa->id)->get();
        return view('backend.beasiswa.show', \compact('beasiswa', 'kriteria_beasiswas'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $beasiswa = Beasiswa::findOrFail($id);
        $kriterias = Kriteria::orderBy('kode', 'ASC')->get();
        $tahun_ajarans = TahunAjaran::orderBy('tahun_ajaran', 'DESC')->get();
        $kriteria_beasiswas = KriteriaBeasiswa::where('beasiswa_id', $beasiswa->id)->get();
        return view('backend.beasiswa.edit', \compact('beasiswa', 'kriterias', 'tahun_ajarans', 'kriteria_beasiswas'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $beasiswa = Beasiswa::findOrFail($id);
        $kriteria_beasiswas = KriteriaBeasiswa::where('beasiswa_id', $beasiswa->id)->get();

        $validated = $request->validate([
            'nama' => 'required',
            'tahun_ajaran_id' => 'required|unique:beasiswa,tahun_ajaran_id,' . $beasiswa->id,
            'subkriteria_id' => 'nullable|array',
            'subkriteria_id.*' => 'nullable'
        ]);
        try {
            $beasiswa->update($validated);

            if ($request->subkriteria_id) {
                foreach ($kriteria_beasiswas as $index => $kriteria_beasiswa) {
                    $subkriteria_id = $request->subkriteria_id[$index] ?? null;
                    if ($subkriteria_id) {
                        $subkriteria = Subkriteria::findOrFail($subkriteria_id);
                        $kriteria_beasiswa->update([
                            'kriteria_id' => $subkriteria->kriteria_id,
                            'subkriteria_id' => $subkriteria_id,
                        ]);
                    } else {
                        $kriteria_beasiswa->update([
                            'kriteria_id' => null,
                            'subkriteria_id' => null,
                        ]);
                    }
                }
            } else {
                // Jika subkriteria_id tidak diisi
                foreach ($kriteria_beasiswas as $kriteria_beasiswa) {
                    $kriteria_beasiswa->update([
                        'kriteria_id' => null,
                        'subkriteria_id' => null,
                    ]);
                }
            }
            Alert::toast('Beasiswa updated successfully!', 'success');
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
        $beasiswa = Beasiswa::findOrFail($id);
        $beasiswa->delete();
        Alert::toast('Beasiswa deleted successfully!', 'success');
        return \redirect()->back();
    }
}
