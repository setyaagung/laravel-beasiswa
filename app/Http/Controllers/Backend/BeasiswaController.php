<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Beasiswa;
use App\Models\Kriteria;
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
            'kuota' => 'required',
            'tahun_ajaran_id' => 'required|unique:beasiswa',
        ]);
        try {
            Beasiswa::create($validated);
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
    public function show(string $id) {}

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $beasiswa = Beasiswa::findOrFail($id);
        $tahun_ajarans = TahunAjaran::orderBy('tahun_ajaran', 'DESC')->get();
        return view('backend.beasiswa.edit', \compact('beasiswa', 'tahun_ajarans'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $beasiswa = Beasiswa::findOrFail($id);

        $validated = $request->validate([
            'nama' => 'required',
            'kuota' => 'required',
            'tahun_ajaran_id' => 'required|unique:beasiswa,tahun_ajaran_id,' . $beasiswa->id,
        ]);
        try {
            $beasiswa->update($validated);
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
