<x-app title="Data Beasiswa">
    <div class="row">
        <div class="col-lg-12 mb-4 order-0">
            <div class="card">
                <div class="card-body">
                    <div class="row mb-4 align-items-center justify-content-between">
                        <div class="col-auto">
                            <h5 class="card-title fw-semibold">Data Beasiswa</h5>
                        </div>
                        <div class="col-auto">
                            <a href="{{ route('beasiswa.index') }}" class="btn btn-secondary btn-sm">
                                <i class="bx bx-arrow-back"></i> Kembali
                            </a>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table" style="width: 100%;">
                            <tr>
                                <th>Nama</th>
                                <td>:</td>
                                <td>{{ $beasiswa->nama }}</td>
                            </tr>
                            <tr>
                                <th>Tahun Ajaran</th>
                                <td>:</td>
                                <td>{{ $beasiswa->tahun_ajaran->tahun_ajaran }}</td>
                            </tr>
                            @foreach ($kriteria_beasiswas as $kb)
                            <tr>
                                <th>{{ $kb->kriteria->nama }}</th>
                                <td>:</td>
                                <td>{{ $kb->subkriteria->nama }}</td>
                            </tr>
                            @endforeach
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app>