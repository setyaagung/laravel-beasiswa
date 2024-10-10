<x-app title="Data Mahasiswa">
    <div class="row">
        <div class="col-lg-12 mb-4 order-0">
            <div class="card">
                <div class="card-body">
                    <div class="row mb-4 align-items-center justify-content-between">
                        <div class="col-auto">
                            <h5 class="card-title fw-semibold">Data Mahasiswa</h5>
                        </div>
                        <div class="col-auto">
                            <a href="{{ route('mahasiswa.index') }}" class="btn btn-secondary btn-sm">
                                <i class="bx bx-arrow-back"></i> Kembali
                            </a>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table" style="width: 100%;">
                            <tr>
                                <th>NIK</th>
                                <td>:</td>
                                <td>{{ $mahasiswa->nik }}</td>
                                <th>Nama</th>
                                <td>:</td>
                                <td>{{ $mahasiswa->nama }}</td>
                            </tr>
                            <tr>
                                <th>Tahun Ajaran</th>
                                <td>:</td>
                                <td>{{ $mahasiswa->tahun_ajaran->tahun_ajaran }}</td>
                                <th>Tempat, Tanggal Lahir</th>
                                <td>:</td>
                                <td>{{ $mahasiswa->tempat_lahir }}, {{
                                    \Carbon\Carbon::parse($mahasiswa->tanggal_lahir)->isoFormat('D MMMM Y') }}</td>
                            </tr>
                            <tr>
                                <th>Jenis Kelamin</th>
                                <td>:</td>
                                <td>{{ $mahasiswa->jenis_kelamin }}</td>
                                <th>Program Studi</th>
                                <td>:</td>
                                <td>{{ $mahasiswa->program_studi }}</td>
                            </tr>
                            <tr>
                                <th>Sekolah Asal</th>
                                <td>:</td>
                                <td>{{ $mahasiswa->sekolah_asal }}</td>
                                <th>Alamat</th>
                                <td>:</td>
                                <td>{{ $mahasiswa->alamat }}</td>
                            </tr>
                            <tr>
                                <th>Nomor Telepon</th>
                                <td>:</td>
                                <td colspan="4">{{ $mahasiswa->nomor_telepon }}</td>
                            </tr>
                            @foreach ($kriteria_mahasiswas as $km)
                            <tr>
                                <th>{{ $km->kriteria->nama }}</th>
                                <td>:</td>
                                <td colspan="4">{{ $km->subkriteria->nama }}</td>
                            </tr>
                            @endforeach
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app>