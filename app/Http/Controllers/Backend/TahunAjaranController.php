<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\TahunAjaran;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class TahunAjaranController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tahun_ajarans = TahunAjaran::orderBy('tahun_ajaran', 'DESC')->get();
        return view('backend.tahun-ajaran.index', \compact('tahun_ajarans'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.tahun-ajaran.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'tahun_ajaran' => 'required|unique:tahun_ajaran'
        ]);
        try {
            TahunAjaran::create($validated);
            Alert::toast('Tahun ajaran created successfully!', 'success');
            return redirect()->back();
        } catch (\Throwable $th) {
            Alert::toast($th->getMessage(), 'error');
            return redirect()->back();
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
        $tahun_ajaran = TahunAjaran::findOrFail($id);
        return view('backend.tahun-ajaran.edit', \compact('tahun_ajaran'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $tahun_ajaran = TahunAjaran::findOrFail($id);
        $validated = $request->validate([
            'tahun_ajaran' => 'required|unique:tahun_ajaran,tahun_ajaran,' . $tahun_ajaran->id
        ]);
        try {
            $tahun_ajaran->update($validated);
            Alert::toast('Tahun ajaran updated successfully!', 'success');
            return redirect()->back();
        } catch (\Throwable $th) {
            Alert::toast($th->getMessage(), 'error');
            return redirect()->back();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $tahun_ajaran = TahunAjaran::findOrFail($id);
        $tahun_ajaran->delete();
        Alert::toast('Tahun ajaran updated successfully!', 'success');
        return redirect()->back();
    }
}
