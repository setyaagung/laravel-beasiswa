<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Kriteria;
use App\Models\Subkriteria;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class SubkriteriaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $subkriterias = Subkriteria::orderBy('kriteria_id', 'ASC')->get();
        return view('backend.subkriteria.index', \compact('subkriterias'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $kriterias = Kriteria::orderBy('kode', 'ASC')->get();
        return view('backend.subkriteria.create', \compact('kriterias'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kriteria_id' => 'required',
            'nama' => 'required',
            'nilai' => 'required'
        ]);
        try {
            Subkriteria::create($validated);
            Alert::toast('Subkriteria created successfully!', 'success');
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
        $subkriteria = Subkriteria::findOrFail($id);
        $kriterias = Kriteria::orderBy('kode', 'ASC')->get();
        return view('backend.subkriteria.edit', \compact('kriterias', 'subkriteria'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $subkriteria = Subkriteria::findOrFail($id);
        $validated = $request->validate([
            'kriteria_id' => 'required',
            'nama' => 'required',
            'nilai' => 'required'
        ]);
        try {
            $subkriteria->update($validated);
            Alert::toast('Subkriteria updated successfully!', 'success');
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
        $subkriteria = Subkriteria::findOrFail($id);
        $subkriteria->delete();
        Alert::toast('Subkriteria deleted successfully!', 'success');
        return \redirect()->back();
    }
}
