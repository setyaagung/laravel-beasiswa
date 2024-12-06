<x-app title="Perhitungan Beasiswa">
    <div class="row">
        <div class="col-lg-12 mb-4 order-0">
            <div class="card">
                <div class="card-body">
                    <div class="row mb-4 align-items-center justify-content-between">
                        <div class="col-auto">
                            <h5 class="card-title fw-semibold">Perhitungan Beasiswa</h5>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table id="example" class="table" style="width: 100%;">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Beasiswa</th>
                                    <th>Kuota</th>
                                    <th>Tahun Ajaran</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($beasiswas as $beasiswa)
                                <tr>
                                    <td>
                                        {{ $loop->iteration}}
                                    </td>
                                    <td>{{ $beasiswa->nama }}</td>
                                    <td>{{ $beasiswa->kuota}} Mahasiswa</td>
                                    <td>{{ $beasiswa->tahun_ajaran->tahun_ajaran }}</td>
                                    <td>
                                        <a href="{{ route('perhitungan.show', $beasiswa->id) }}"
                                            class="btn btn-sm btn-info">
                                            <i class="bx bx-show"></i> Perhitungan
                                        </a>
                                        <a href="{{ route('perhitungan.print',$beasiswa->id) }}"
                                            class="btn btn-sm btn-danger" target="_blank">
                                            <i class="bx bxs-file-pdf"></i> Hasil
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app>
