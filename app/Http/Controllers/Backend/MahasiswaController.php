<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Kriteria;
use App\Models\KriteriaMahasiswa;
use App\Models\Mahasiswa;
use App\Models\Subkriteria;
use App\Models\TahunAjaran;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class MahasiswaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $mahasiswas = Mahasiswa::orderBy('nama', 'ASC')->get();
        return view('backend.mahasiswa.index', \compact('mahasiswas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $kriterias = Kriteria::orderBy('kode', 'ASC')->get();
        $tahun_ajarans = TahunAjaran::orderBy('tahun_ajaran', 'DESC')->get();
        return view('backend.mahasiswa.create', \compact('kriterias', 'tahun_ajarans'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'tahun_ajaran_id' => 'required',
            'nik' => 'required|unique:mahasiswa',
            'nama' => 'required',
            'tempat_lahir' => 'required',
            'tanggal_lahir' => 'required',
            'jenis_kelamin' => 'required',
            'program_studi' => 'required',
            'sekolah_asal' => 'required',
            'alamat' => 'required',
            'nomor_telepon' => 'required',
            'subkriteria_id' => 'nullable|array',
            'subkriteria_id.*' => 'nullable'
        ]);
        try {
            $mahasiswa = Mahasiswa::create($validated);
            if ($request->subkriteria_id) {
                foreach ($request->subkriteria_id as $index) {
                    if ($index) {
                        $subkriteria = Subkriteria::findOrFail($index);
                        KriteriaMahasiswa::create([
                            'mahasiswa_id' => $mahasiswa->id,
                            'kriteria_id' => $subkriteria->kriteria_id,
                            'subkriteria_id' => $index,
                        ]);
                    } else {
                        KriteriaMahasiswa::create([
                            'mahasiswa_id' => $mahasiswa->id,
                            'kriteria_id' => $request->input('kriteria_id'),
                            'subkriteria_id' => null,
                        ]);
                    }
                }
            } else {
                KriteriaMahasiswa::create([
                    'mahasiswa_id' => $mahasiswa->id,
                    'kriteria_id' => $request->input('kriteria_id'),
                    'subkriteria_id' => null,
                ]);
            }
            Alert::toast('Mahasiswa created successfully!', 'success');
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
        $mahasiswa = Mahasiswa::findOrFail($id);
        $kriteria_mahasiswas = KriteriaMahasiswa::where('mahasiswa_id', $mahasiswa->id)->get();
        return view('backend.mahasiswa.show', \compact('mahasiswa', 'kriteria_mahasiswas'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);
        $tahun_ajarans = TahunAjaran::orderBy('tahun_ajaran', 'DESC')->get();
        $kriterias = Kriteria::orderBy('kode', 'ASC')->get();
        $kriteria_mahasiswas = KriteriaMahasiswa::where('mahasiswa_id', $mahasiswa->id)->get();
        return view('backend.mahasiswa.edit', \compact('kriterias', 'mahasiswa', 'kriteria_mahasiswas', 'tahun_ajarans'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);
        $kriteria_mahasiswas = KriteriaMahasiswa::where('mahasiswa_id', $mahasiswa->id)->get();

        $validated = $request->validate([
            'tahun_ajaran_id' => 'required',
            'nik' => 'required|unique:mahasiswa,nik,' . $mahasiswa->id,
            'nama' => 'required',
            'tempat_lahir' => 'required',
            'tanggal_lahir' => 'required',
            'jenis_kelamin' => 'required',
            'program_studi' => 'required',
            'sekolah_asal' => 'required',
            'alamat' => 'required',
            'nomor_telepon' => 'required',
            'subkriteria_id' => 'nullable|array',
            'subkriteria_id.*' => 'nullable'
        ]);
        try {
            $mahasiswa->update($validated);

            if ($request->subkriteria_id) {
                foreach ($kriteria_mahasiswas as $index => $kriteria_mahasiswa) {
                    $subkriteria_id = $request->subkriteria_id[$index] ?? null;
                    if ($subkriteria_id) {
                        $subkriteria = Subkriteria::findOrFail($subkriteria_id);
                        $kriteria_mahasiswa->update([
                            'kriteria_id' => $subkriteria->kriteria_id,
                            'subkriteria_id' => $subkriteria_id,
                        ]);
                    } else {
                        $kriteria_mahasiswa->update([
                            'kriteria_id' => $request->input('kriteria_id'),
                            'subkriteria_id' => null,
                        ]);
                    }
                }
            } else {
                // Jika subkriteria_id tidak diisi
                foreach ($kriteria_mahasiswas as $kriteria_mahasiswa) {
                    $kriteria_mahasiswa->update([
                        'kriteria_id' => $request->input('kriteria_id'),
                        'subkriteria_id' => null,
                    ]);
                }
            }
            Alert::toast('Mahasiswa updated successfully!', 'success');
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
        $mahasiswa = Mahasiswa::findOrFail($id);
        $mahasiswa->delete();
        Alert::toast('Mahasiswa deleted successfully!', 'success');
        return redirect()->back();
    }
}
