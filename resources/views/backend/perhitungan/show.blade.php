<x-app title="Perhitungan">
    <div class="nav-align-top mb-4">
        <ul class="nav nav-tabs" role="tablist">
            <li class="nav-item">
                <button type="button" class="nav-link active" role="tab" data-bs-toggle="tab"
                    data-bs-target="#navs-top-bwm-promethee" aria-controls="navs-top-bwm-promethee"
                    aria-selected="true">BWM PROMETHEE</button>
            </li>
            <li class="nav-item">
                <button type="button" class="nav-link" role="tab" data-bs-toggle="tab"
                    data-bs-target="#navs-top-bwm-topsis" aria-controls="navs-top-bwm-topsis" aria-selected="false">BWM
                    TOPSIS</button>
            </li>
            <li class="nav-item">
                <button type="button" class="nav-link" role="tab" data-bs-toggle="tab"
                    data-bs-target="#navs-top-bwm-saw" aria-controls="navs-top-bwm-saw" aria-selected="false">BWM
                    SAW</button>
            </li>
            <li class="nav-item">
                <button type="button" class="nav-link" role="tab" data-bs-toggle="tab"
                    data-bs-target="#navs-top-bwm-smart-promethee" aria-controls="navs-top-bwm-smart-promethee"
                    aria-selected="false">BWM
                    SMART PROMETHEE</button>
            </li>
        </ul>
        <div class="tab-content">
            <div class="tab-pane fade show active" id="navs-top-bwm-promethee" role="tabpanel">
                <div class="row">
                    <div class="col-lg-12 order-0">
                        <div class="card border-0 shadow mb-4">
                            <div class="card-body">
                                @php
                                // Hitung total nilai untuk setiap kriteria
                                $totalValues = \App\Models\Kriteria::whereIn('kode',
                                $kriterias->pluck('kode'))->pluck('nilai', 'id')->toArray();

                                // Hitung Matriks Perbandingan
                                $comparisons = [];
                                foreach ($kriterias as $kriteria) {
                                $comparisons[$kriteria->id] = [];
                                foreach ($kriterias as $c) {
                                $comparisons[$kriteria->id][$c->id] = $totalValues[$c->id] /
                                $totalValues[$kriteria->id];
                                }
                                }

                                // Hitung total baris
                                $rowSums = [];
                                foreach ($kriterias as $kriteria) {
                                $rowSums[$kriteria->id] = array_sum($comparisons[$kriteria->id]);
                                }

                                // Hitung bobot kriteria menggunakan BWM
                                $bobotKriteria = [];
                                foreach ($kriterias as $kriteria) {
                                $bobotKriteria[$kriteria->id] = 0;
                                foreach ($kriterias as $c) {
                                $bobotKriteria[$kriteria->id] += $totalValues[$c->id] / $totalValues[$kriteria->id];
                                }
                                $bobotKriteria[$kriteria->id] = 1 / $bobotKriteria[$kriteria->id];
                                }

                                // Normalisasi bobot kriteria
                                $sumBobot = array_sum($bobotKriteria);
                                foreach ($bobotKriteria as $id => $value) {
                                $bobotKriteria[$id] = $value / $sumBobot;
                                }

                                // Hitung nilai eigen
                                $eigenValues = [];
                                $lambdaMax = 0;
                                $numberOfKriterias = count($kriterias);
                                foreach ($kriterias as $kriteria) {
                                $eigenValues[$kriteria->id] = $rowSums[$kriteria->id] *
                                $bobotKriteria[$kriteria->id];
                                $lambdaMax += $eigenValues[$kriteria->id];
                                }

                                // Hitung CI dan CR
                                $CI = ($lambdaMax - $numberOfKriterias) / ($numberOfKriterias - 1);

                                // Indeks Acak (RI) berdasarkan jumlah kriteria
                                $RIs = [0, 0 , 0, 0.58, 0.90, 1.12, 1.24, 1.32, 1.41, 1.45, 1.49];
                                $RI = $RIs[$numberOfKriterias] ?? 0;
                                $CR = $CI / $RI;

                                // Tentukan apakah konsisten atau tidak
                                $isConsistent = $CR <= 0.1; @endphp <h6 class="card-title fw-semibold">Best Worst
                                    Method
                                    </h6>
                                    <hr>
                                    <span class="card-title fw-semibold">Nilai dari Setiap Kriteria</span>
                                    <div class="table-responsive">
                                        <table class="table mb-4">
                                            <thead>
                                                <tr>
                                                    @foreach ($kriterias as $kriteria)
                                                    <th>{{ $kriteria->kode }}</th>
                                                    @endforeach
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    @foreach ($kriterias as $kriteria)
                                                    <td>{{ $kriteria->nilai }}</td>
                                                    @endforeach
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>

                                    <span class="card-title fw-semibold">Perbandingan Kriteria</span>
                                    <div class="table-responsive">
                                        <table class="table mb-4">
                                            <thead>
                                                <tr>
                                                    <th>Kriteria</th>
                                                    @foreach ($kriterias as $kriteria)
                                                    <th>{{ $kriteria->kode }}</th>
                                                    @endforeach
                                                    <th>Total</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($kriterias as $kriteria)
                                                <tr>
                                                    <td>{{ $kriteria->kode }}</td>
                                                    @foreach ($kriterias as $c)
                                                    <td>{{ number_format($comparisons[$kriteria->id][$c->id], 3,
                                                        ',',
                                                        '') }}
                                                    </td>
                                                    @endforeach
                                                    <td>{{ number_format($rowSums[$kriteria->id], 3, ',', '') }}
                                                    </td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>

                                    <span class="card-title fw-semibold">Bobot Akhir Kriteria</span>
                                    <div class="table-responsive">
                                        <table class="table mb-4">
                                            <thead>
                                                <tr>
                                                    <th>Kriteria</th>
                                                    @foreach ($kriterias as $kriteria)
                                                    <th>{{ $kriteria->kode }}</th>
                                                    @endforeach
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>Bobot</td>
                                                    @foreach ($kriterias as $kriteria)
                                                    <td>{{ number_format($bobotKriteria[$kriteria->id], 3, ',', '')
                                                        }}
                                                    </td>
                                                    @endforeach
                                                </tr>
                                            </tbody>
                                            <tfoot style="display: none;">
                                                <tr>
                                                    <th>Eigen Value</th>
                                                    @foreach ($kriterias as $kriteria)
                                                    <th>{{ number_format($eigenValues[$kriteria->id], 3, ',', '') }}
                                                    </th>
                                                    @endforeach
                                                </tr>
                                                <tr>
                                                    <th>Lambda Max</th>
                                                    <th colspan="{{ count($kriterias) }}">{{
                                                        number_format($lambdaMax,
                                                        4,
                                                        ',', '') }}</th>
                                                </tr>
                                                <tr>
                                                    <th>Consistency Index</th>
                                                    <th colspan="{{ count($kriterias) }}">{{ number_format($CI, 3,
                                                        ',',
                                                        '')
                                                        }}</th>
                                                </tr>
                                                <tr>
                                                    <th>Ratio Index</th>
                                                    <th colspan="{{ count($kriterias) }}">{{ number_format($RI, 3,
                                                        ',',
                                                        '')
                                                        }}</th>
                                                </tr>
                                                <tr>
                                                    <th>Consistency Ratio</th>
                                                    <th>{{ number_format($CR, 3, ',', '') }}</th>
                                                    <th colspan="{{ count($kriterias) - 1 }}">{{ $isConsistent ?
                                                        'Konsisten'
                                                        : 'Tidak Konsisten' }}</th>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-12 order-0">
                        <div class="card border-0 shadow mb-4">
                            <div class="card-body">
                                <div class="row mb-4 align-items-center justify-content-between">
                                    <div class="col-auto">
                                        <h5 class="card-title fw-semibold">PROMETHEE</h5>
                                    </div>
                                </div>
                                <hr style="margin-top: -20px;">
                                <span class="card-title fw-semibold mb-4">Nilai Kriteria Mahasiswa</span>
                                <div class="table-responsive">
                                    <table class="table mt-3 mb-4">
                                        <thead>
                                            <tr>
                                                <th>Mahasiswa</th>
                                                @foreach ($kriterias as $kriteria)
                                                <th>{{ $kriteria->kode }}</th>
                                                @endforeach
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($mahasiswas as $mahasiswa)
                                            <tr>
                                                <td>{{ $mahasiswa->nama }}</td>
                                                @php
                                                $kriteria_mahasiswas =
                                                \App\Models\KriteriaMahasiswa::where('mahasiswa_id',
                                                $mahasiswa->id)->get();
                                                @endphp
                                                @foreach ($kriteria_mahasiswas as $km)
                                                <td>{{ $km->subkriteria->nilai }}</td>
                                                @endforeach
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>

                                <span class="card-title fw-semibold mb-4">Nilai Akhir</span>
                                <div class="table-responsive">
                                    <table class="table mb-4">
                                        <thead>
                                            <tr>
                                                <th>Mahasiswa</th>
                                                @foreach ($kriterias as $kriteria)
                                                <th>{{ $kriteria->kode }}</th>
                                                @endforeach
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($mahasiswas as $mahasiswa)
                                            <tr>
                                                <td>{{ $mahasiswa->nama }}</td>
                                                @php
                                                $kriteria_mahasiswas =
                                                \App\Models\KriteriaMahasiswa::where('mahasiswa_id',
                                                $mahasiswa->id)->get();
                                                @endphp
                                                @foreach ($kriteria_mahasiswas as $km)
                                                <td>
                                                    @php
                                                    $nilai = $km->subkriteria->nilai; // Get the nilai

                                                    // Get the bobot for the current kriteria
                                                    $bobot = $kriterias->where('id', $km->kriteria_id)->first()->bobot
                                                    ?? 0; // Use null coalescing to avoid error

                                                    // Calculate the nilai akhir
                                                    $nilai_akhir = $nilai * $bobot;

                                                    echo number_format($nilai_akhir, 3, ',', '');
                                                    @endphp
                                                </td>
                                                @endforeach
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                <span class="card-title fw-semibold mb-4">Nilai Preferensi Kriteria</span>
                                <div class="table-responsive mb-5">
                                    <table class="table mb-4">
                                        <thead>
                                            <tr>
                                                <th class="align-middle" rowspan="2">Kriteria</th>
                                                @foreach ($mahasiswas as $m1)
                                                @foreach ($mahasiswas as $m2)
                                                @if ($m1->id !== $m2->id)
                                                <th colspan="2">({{ $m1->id }}, {{ $m2->id }})</th>
                                                @endif
                                                @endforeach
                                                @endforeach
                                            </tr>
                                            <tr>
                                                @foreach ($mahasiswas as $m1)
                                                @foreach ($mahasiswas as $m2)
                                                @if ($m1->id !== $m2->id)
                                                <th>d = ({{ $m1->id }} - {{ $m2->id }})</th>
                                                <th>H(d)</th>
                                                @endif
                                                @endforeach
                                                @endforeach
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($kriterias as $kriteria)
                                            <tr>
                                                <td>{{ $kriteria->kode }}</td>
                                                @foreach ($mahasiswas as $m1)
                                                @foreach ($mahasiswas as $m2)
                                                @if ($m1->id !== $m2->id)
                                                @php
                                                $nilai_preferensi = $nilai_mahasiswas[$m1->id][$kriteria->id] -
                                                $nilai_mahasiswas[$m2->id][$kriteria->id];
                                                @endphp
                                                <td>{{ number_format($nilai_preferensi, 3, ',', '.') }}</td>
                                                <td>
                                                    @if ($nilai_preferensi <= 0) 0 @else {{
                                                        number_format($nilai_preferensi, 3, ',' , '.' ) }} @endif </td>
                                                        @endif
                                                        @endforeach
                                                        @endforeach
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                <span class="card-title fw-semibold">Nilai Preferensi Multikriteria</span>
                                <div class="table-responsive mb-5">
                                    <table class="table mb-4">
                                        <thead>
                                            <tr>
                                                <th></th>
                                                @foreach ($mahasiswas as $mahasiswa)
                                                <th>{{ $mahasiswa->id }}</th>
                                                @endforeach
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($mahasiswas as $mahasiswa1)
                                            <tr>
                                                <td>{{ $mahasiswa1->id }}</td>
                                                @foreach ($mahasiswas as $mahasiswa2)
                                                @if ($mahasiswa1->id !== $mahasiswa2->id)
                                                <td>
                                                    {{
                                                    number_format($preferensi_mahasiswas[$mahasiswa1->id][$mahasiswa2->id]
                                                    ?? '-', 3, ',', '.') }}
                                                </td>
                                                @else
                                                <td class="bg-primary text-white">-</td>
                                                @endif
                                                @endforeach
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                <span class="card-title fw-semibold">Leaving Flow dan Entering Flow</span>
                                <div class="table-responsive">
                                    <table class="table mb-4">
                                        <thead>
                                            <tr>
                                                <th>Mahasiswa</th>
                                                <th>Leaving Flow</th>
                                                <th>Entering Flow</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($mahasiswas as $mahasiswa)
                                            <tr>
                                                <td>{{ $mahasiswa->nama }}</td>
                                                <td>{{ number_format($total_leaving_flow[$mahasiswa->id] ?? 0, 3, ',',
                                                    '-') }}</td>
                                                <td>{{ number_format($total_entering_flow[$mahasiswa->id] ?? 0, 3, ',',
                                                    '-') }}</td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                <span class="card-title fw-semibold">Net Flow dan Ranking</span>
                                <div class="table-responsive">
                                    <table class="table mb-4">
                                        <thead>
                                            <tr>
                                                <th>Mahasiswa</th>
                                                <th>Net Flow</th>
                                                <th>Ranking</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($sorted_mahasiswas as $data)
                                            <tr>
                                                <td>{{ $data['mahasiswa']->nama }}</td>
                                                <td>{{ number_format($data['net_flow'], 3, ',', ',') }}</td>
                                                <td>{{ $data['ranking'] }}</td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="tab-pane fade" id="navs-top-bwm-topsis" role="tabpanel">
                <div class="row">
                    <div class="col-lg-12 order-0">
                        <div class="card border-0 shadow mb-4">
                            <div class="card-body">
                                @php
                                // Hitung total nilai untuk setiap kriteria
                                $totalValues = \App\Models\Kriteria::whereIn('kode',
                                $kriterias->pluck('kode'))->pluck('nilai', 'id')->toArray();

                                // Hitung Matriks Perbandingan
                                $comparisons = [];
                                foreach ($kriterias as $kriteria) {
                                $comparisons[$kriteria->id] = [];
                                foreach ($kriterias as $c) {
                                $comparisons[$kriteria->id][$c->id] = $totalValues[$c->id] /
                                $totalValues[$kriteria->id];
                                }
                                }

                                // Hitung total baris
                                $rowSums = [];
                                foreach ($kriterias as $kriteria) {
                                $rowSums[$kriteria->id] = array_sum($comparisons[$kriteria->id]);
                                }

                                // Hitung bobot kriteria menggunakan BWM
                                $bobotKriteria = [];
                                foreach ($kriterias as $kriteria) {
                                $bobotKriteria[$kriteria->id] = 0;
                                foreach ($kriterias as $c) {
                                $bobotKriteria[$kriteria->id] += $totalValues[$c->id] / $totalValues[$kriteria->id];
                                }
                                $bobotKriteria[$kriteria->id] = 1 / $bobotKriteria[$kriteria->id];
                                }

                                // Normalisasi bobot kriteria
                                $sumBobot = array_sum($bobotKriteria);
                                foreach ($bobotKriteria as $id => $value) {
                                $bobotKriteria[$id] = $value / $sumBobot;
                                }

                                // Hitung nilai eigen
                                $eigenValues = [];
                                $lambdaMax = 0;
                                $numberOfKriterias = count($kriterias);
                                foreach ($kriterias as $kriteria) {
                                $eigenValues[$kriteria->id] = $rowSums[$kriteria->id] *
                                $bobotKriteria[$kriteria->id];
                                $lambdaMax += $eigenValues[$kriteria->id];
                                }

                                // Hitung CI dan CR
                                $CI = ($lambdaMax - $numberOfKriterias) / ($numberOfKriterias - 1);

                                // Indeks Acak (RI) berdasarkan jumlah kriteria
                                $RIs = [0, 0 , 0, 0.58, 0.90, 1.12, 1.24, 1.32, 1.41, 1.45, 1.49];
                                $RI = $RIs[$numberOfKriterias] ?? 0;
                                $CR = $CI / $RI;

                                // Tentukan apakah konsisten atau tidak
                                $isConsistent = $CR <= 0.1; @endphp <h6 class="card-title fw-semibold">Best Worst
                                    Method
                                    </h6>
                                    <hr>
                                    <span class="card-title fw-semibold">Nilai dari Setiap Kriteria</span>
                                    <div class="table-responsive">
                                        <table class="table mb-4">
                                            <thead>
                                                <tr>
                                                    @foreach ($kriterias as $kriteria)
                                                    <th>{{ $kriteria->kode }}</th>
                                                    @endforeach
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    @foreach ($kriterias as $kriteria)
                                                    <td>{{ $kriteria->nilai }}</td>
                                                    @endforeach
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>

                                    <span class="card-title fw-semibold">Perbandingan Kriteria</span>
                                    <div class="table-responsive">
                                        <table class="table mb-4">
                                            <thead>
                                                <tr>
                                                    <th>Kriteria</th>
                                                    @foreach ($kriterias as $kriteria)
                                                    <th>{{ $kriteria->kode }}</th>
                                                    @endforeach
                                                    <th>Total</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($kriterias as $kriteria)
                                                <tr>
                                                    <td>{{ $kriteria->kode }}</td>
                                                    @foreach ($kriterias as $c)
                                                    <td>{{ number_format($comparisons[$kriteria->id][$c->id], 3,
                                                        ',',
                                                        '') }}
                                                    </td>
                                                    @endforeach
                                                    <td>{{ number_format($rowSums[$kriteria->id], 3, ',', '') }}
                                                    </td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>

                                    <span class="card-title fw-semibold">Bobot Akhir Kriteria</span>
                                    <div class="table-responsive">
                                        <table class="table mb-4">
                                            <thead>
                                                <tr>
                                                    <th>Kriteria</th>
                                                    @foreach ($kriterias as $kriteria)
                                                    <th>{{ $kriteria->kode }}</th>
                                                    @endforeach
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>Bobot</td>
                                                    @foreach ($kriterias as $kriteria)
                                                    <td>{{ number_format($bobotKriteria[$kriteria->id], 3, ',', '')
                                                        }}
                                                    </td>
                                                    @endforeach
                                                </tr>
                                            </tbody>
                                            <tfoot style="display: none;">
                                                <tr>
                                                    <th>Eigen Value</th>
                                                    @foreach ($kriterias as $kriteria)
                                                    <th>{{ number_format($eigenValues[$kriteria->id], 3, ',', '') }}
                                                    </th>
                                                    @endforeach
                                                </tr>
                                                <tr>
                                                    <th>Lambda Max</th>
                                                    <th colspan="{{ count($kriterias) }}">{{
                                                        number_format($lambdaMax,
                                                        4,
                                                        ',', '') }}</th>
                                                </tr>
                                                <tr>
                                                    <th>Consistency Index</th>
                                                    <th colspan="{{ count($kriterias) }}">{{ number_format($CI, 3,
                                                        ',',
                                                        '')
                                                        }}</th>
                                                </tr>
                                                <tr>
                                                    <th>Ratio Index</th>
                                                    <th colspan="{{ count($kriterias) }}">{{ number_format($RI, 3,
                                                        ',',
                                                        '')
                                                        }}</th>
                                                </tr>
                                                <tr>
                                                    <th>Consistency Ratio</th>
                                                    <th>{{ number_format($CR, 3, ',', '') }}</th>
                                                    <th colspan="{{ count($kriterias) - 1 }}">{{ $isConsistent ?
                                                        'Konsisten'
                                                        : 'Tidak Konsisten' }}</th>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-12 order-0">
                        <div class="card border-0 shadow mb-4">
                            <div class="card-body">
                                <h6 class="card-title fw-semibold">TOPSIS</h6>
                                <hr>
                                <span class="card-title fw-semibold">Nilai dari Setiap Alternatif</span>
                                <div class="table-responsive">
                                    <table class="table mb-4">
                                        <thead>
                                            <tr>
                                                <th>Mahasiswa</th>
                                                @foreach($kriterias as $kriteria)
                                                <th>{{ $kriteria->kode }}</th>
                                                @endforeach
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($mahasiswas as $mahasiswa)
                                            <tr>
                                                <td>{{ $mahasiswa->nama }}</td>
                                                @php
                                                // Ambil data kriteria mahasiswa
                                                $kriteria_mahasiswas =
                                                \App\Models\KriteriaMahasiswa::where('mahasiswa_id',
                                                $mahasiswa->id)->get();
                                                @endphp
                                                @foreach ($kriteria_mahasiswas as $km)
                                                <td>{{ $km->subkriteria->nilai }}</td>
                                                @endforeach
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                <span class="card-title fw-semibold">Matriks Keputusan Normalisasi</span>
                                <div class="table-responsive">
                                    <table class="table mb-4">
                                        <thead>
                                            <tr>
                                                <th>Mahasiswa</th>
                                                @foreach ($kriterias as $kriteria)
                                                <th>{{ $kriteria->kode }}</th>
                                                @endforeach
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr class="bg-primary text-white">
                                                <td>Pembagi</td>
                                                @foreach ($divisors as $divisor)
                                                <td>{{ number_format($divisor, 3,',') }}</td>
                                                @endforeach
                                            </tr>
                                            @foreach ($mahasiswas as $index => $mahasiswa)
                                            <tr>
                                                <td>{{ $mahasiswa->nama }}</td>
                                                @foreach ($normalized_matrix[$index] as $value)
                                                <td>{{ number_format($value, 3,',') }}</td>
                                                @endforeach
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                <span class="card-title fw-semibold">Matriks Keputusan Normalisasi Terbobot</span>
                                <div class="table-responsive">
                                    <table class="table mb-4">
                                        <thead>
                                            <tr>
                                                <th>Mahasiswa</th>
                                                @foreach($kriterias as $kriteria)
                                                <th>{{ $kriteria->kode }}</th>
                                                @endforeach
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($mahasiswas as $index => $mahasiswa)
                                            <tr>
                                                <td>{{ $mahasiswa->nama }}</td>
                                                @foreach ($weighted_normalized_matrix[$index] as $value)
                                                <td>{{ number_format($value, 3,',') }}</td>
                                                @endforeach
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                <span class="card-title fw-semibold">Solusi Ideal Positif (A+) dan Solusi Ideal Negatif
                                    (A-)</span>
                                <div class="table-responsive">
                                    <table class="table mb-4">
                                        <thead>
                                            <tr>
                                                <th></th>
                                                @foreach($kriterias as $kriteria)
                                                <th>{{ $kriteria->kode }}</th>
                                                @endforeach
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <th>Positif</th>
                                                @foreach ($ideal_positive as $value)
                                                <td>{{ number_format($value, 3,',') }}</td>
                                                @endforeach
                                            </tr>
                                            <tr>
                                                <th>Negatif</th>
                                                @foreach ($ideal_negative as $value)
                                                <td>{{ number_format($value, 3,',') }}</td>
                                                @endforeach
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <span class="card-title fw-semibold">Jarak Terhadap Solusi Ideal Positif (D+) dan Solusi
                                    Ideal Negatif (D-)</span>
                                <div class="table-responsive">
                                    <table class="table mb-4">
                                        <thead>
                                            <tr>
                                                <th>Mahasiswa</th>
                                                <th>Jarak Positif</th>
                                                <th>Jarak Negatif</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($mahasiswas as $index => $mahasiswa)
                                            <tr>
                                                <td>{{ $mahasiswa->nama }}</td>
                                                <td>{{ number_format($distances_positive[$index], 3, ',', '.') }}</td>
                                                <td>{{ number_format($distances_negative[$index], 3, ',', '.') }}</td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                <span class="card-title fw-semibold">Skor Preferensi (V)</span>
                                <div class="table-responsive">
                                    <table class="table mb-4">
                                        <thead>
                                            <tr>
                                                <th>Mahasiswa</th>
                                                <th>Skor Preferensi</th>
                                                <th>Ranking</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @php
                                            // Menghitung peringkat berdasarkan skor preferensi
                                            $sortedScores = $preference_scores;
                                            arsort($sortedScores); // Urutkan skor dari yang tertinggi
                                            $rankingss = [];
                                            $currentRank = 1;
                                            foreach ($sortedScores as $index => $score) {
                                            $rankingss[$index] = $currentRank++;
                                            }
                                            @endphp
                                            @foreach ($mahasiswas as $i => $mahasiswa)
                                            <tr>
                                                <td>{{ $mahasiswa->nama }}</td>
                                                <td>{{ number_format($preference_scores[$i], 3,',') }}</td>
                                                <td>{{ $rankingss[$i] ?? '-' }}</td> <!-- Tampilkan peringkat -->
                                            </tr>
                                            @endforeach
                                        </tbody>

                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="tab-pane fade" id="navs-top-bwm-saw" role="tabpanel">
                <div class="row">
                    <div class="col-lg-12 order-0">
                        <div class="card border-0 shadow mb-4">
                            <div class="card-body">
                                @php
                                // Hitung total nilai untuk setiap kriteria
                                $totalValues = \App\Models\Kriteria::whereIn('kode',
                                $kriterias->pluck('kode'))->pluck('nilai', 'id')->toArray();

                                // Hitung Matriks Perbandingan
                                $comparisons = [];
                                foreach ($kriterias as $kriteria) {
                                $comparisons[$kriteria->id] = [];
                                foreach ($kriterias as $c) {
                                $comparisons[$kriteria->id][$c->id] = $totalValues[$c->id] /
                                $totalValues[$kriteria->id];
                                }
                                }

                                // Hitung total baris
                                $rowSums = [];
                                foreach ($kriterias as $kriteria) {
                                $rowSums[$kriteria->id] = array_sum($comparisons[$kriteria->id]);
                                }

                                // Hitung bobot kriteria menggunakan BWM
                                $bobotKriteria = [];
                                foreach ($kriterias as $kriteria) {
                                $bobotKriteria[$kriteria->id] = 0;
                                foreach ($kriterias as $c) {
                                $bobotKriteria[$kriteria->id] += $totalValues[$c->id] / $totalValues[$kriteria->id];
                                }
                                $bobotKriteria[$kriteria->id] = 1 / $bobotKriteria[$kriteria->id];
                                }

                                // Normalisasi bobot kriteria
                                $sumBobot = array_sum($bobotKriteria);
                                foreach ($bobotKriteria as $id => $value) {
                                $bobotKriteria[$id] = $value / $sumBobot;
                                }

                                // Hitung nilai eigen
                                $eigenValues = [];
                                $lambdaMax = 0;
                                $numberOfKriterias = count($kriterias);
                                foreach ($kriterias as $kriteria) {
                                $eigenValues[$kriteria->id] = $rowSums[$kriteria->id] *
                                $bobotKriteria[$kriteria->id];
                                $lambdaMax += $eigenValues[$kriteria->id];
                                }

                                // Hitung CI dan CR
                                $CI = ($lambdaMax - $numberOfKriterias) / ($numberOfKriterias - 1);

                                // Indeks Acak (RI) berdasarkan jumlah kriteria
                                $RIs = [0, 0 , 0, 0.58, 0.90, 1.12, 1.24, 1.32, 1.41, 1.45, 1.49];
                                $RI = $RIs[$numberOfKriterias] ?? 0;
                                $CR = $CI / $RI;

                                // Tentukan apakah konsisten atau tidak
                                $isConsistent = $CR <= 0.1; @endphp <h6 class="card-title fw-semibold">Best Worst
                                    Method
                                    </h6>
                                    <hr>
                                    <span class="card-title fw-semibold">Nilai dari Setiap Kriteria</span>
                                    <div class="table-responsive">
                                        <table class="table mb-4">
                                            <thead>
                                                <tr>
                                                    @foreach ($kriterias as $kriteria)
                                                    <th>{{ $kriteria->kode }}</th>
                                                    @endforeach
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    @foreach ($kriterias as $kriteria)
                                                    <td>{{ $kriteria->nilai }}</td>
                                                    @endforeach
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>

                                    <span class="card-title fw-semibold">Perbandingan Kriteria</span>
                                    <div class="table-responsive">
                                        <table class="table mb-4">
                                            <thead>
                                                <tr>
                                                    <th>Kriteria</th>
                                                    @foreach ($kriterias as $kriteria)
                                                    <th>{{ $kriteria->kode }}</th>
                                                    @endforeach
                                                    <th>Total</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($kriterias as $kriteria)
                                                <tr>
                                                    <td>{{ $kriteria->kode }}</td>
                                                    @foreach ($kriterias as $c)
                                                    <td>{{ number_format($comparisons[$kriteria->id][$c->id], 3,
                                                        ',',
                                                        '') }}
                                                    </td>
                                                    @endforeach
                                                    <td>{{ number_format($rowSums[$kriteria->id], 3, ',', '') }}
                                                    </td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>

                                    <span class="card-title fw-semibold">Bobot Akhir Kriteria</span>
                                    <div class="table-responsive">
                                        <table class="table mb-4">
                                            <thead>
                                                <tr>
                                                    <th>Kriteria</th>
                                                    @foreach ($kriterias as $kriteria)
                                                    <th>{{ $kriteria->kode }}</th>
                                                    @endforeach
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>Bobot</td>
                                                    @foreach ($kriterias as $kriteria)
                                                    <td>{{ number_format($bobotKriteria[$kriteria->id], 3, ',', '')
                                                        }}
                                                    </td>
                                                    @endforeach
                                                </tr>
                                            </tbody>
                                            <tfoot style="display: none;">
                                                <tr>
                                                    <th>Eigen Value</th>
                                                    @foreach ($kriterias as $kriteria)
                                                    <th>{{ number_format($eigenValues[$kriteria->id], 3, ',', '') }}
                                                    </th>
                                                    @endforeach
                                                </tr>
                                                <tr>
                                                    <th>Lambda Max</th>
                                                    <th colspan="{{ count($kriterias) }}">{{
                                                        number_format($lambdaMax,
                                                        4,
                                                        ',', '') }}</th>
                                                </tr>
                                                <tr>
                                                    <th>Consistency Index</th>
                                                    <th colspan="{{ count($kriterias) }}">{{ number_format($CI, 3,
                                                        ',',
                                                        '')
                                                        }}</th>
                                                </tr>
                                                <tr>
                                                    <th>Ratio Index</th>
                                                    <th colspan="{{ count($kriterias) }}">{{ number_format($RI, 3,
                                                        ',',
                                                        '')
                                                        }}</th>
                                                </tr>
                                                <tr>
                                                    <th>Consistency Ratio</th>
                                                    <th>{{ number_format($CR, 3, ',', '') }}</th>
                                                    <th colspan="{{ count($kriterias) - 1 }}">{{ $isConsistent ?
                                                        'Konsisten'
                                                        : 'Tidak Konsisten' }}</th>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-12 order-0">
                        <div class="card border-0 shadow mb-4">
                            <div class="card-body">
                                <h6 class="card-title fw-semibold">SAW</h6>
                                <hr>
                                <span class="card-title fw-semibold">Nilai dari Setiap Alternatif</span>
                                <div class="table-responsive">
                                    <table class="table mb-4">
                                        <thead>
                                            <tr>
                                                <th>Mahasiswa</th>
                                                @foreach($kriterias as $kriteria)
                                                <th>{{ $kriteria->kode }}</th>
                                                @endforeach
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($mahasiswas as $mahasiswa)
                                            <tr>
                                                <td>{{ $mahasiswa->nama }}</td>
                                                @php
                                                // Ambil data kriteria mahasiswa
                                                $kriteria_mahasiswas =
                                                \App\Models\KriteriaMahasiswa::where('mahasiswa_id',
                                                $mahasiswa->id)->get();
                                                @endphp
                                                @foreach ($kriteria_mahasiswas as $km)
                                                <td>{{ $km->subkriteria->nilai }}</td>
                                                @endforeach
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                <span class="card-title fw-semibold">Matrik Keputusan Normalisasi</span>
                                <div class="table-responsive">
                                    <table class="table mb-4">
                                        <thead>
                                            <tr>
                                                <th>Mahasiswa</th>
                                                @foreach($kriterias as $kriteria)
                                                <th>{{ $kriteria->kode }}</th>
                                                @endforeach
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($mahasiswas as $mahasiswa)
                                            <tr>
                                                <td>{{ $mahasiswa->nama }}</td>
                                                @foreach ($normalizedValues[$mahasiswa->id] as $value)
                                                <td>{{ number_format($value, 3, ',', ',') }}</td>
                                                @endforeach
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                <span class="card-title fw-semibold">Matriks Keputusan Normalisasi Terbobot</span>
                                <div class="table-responsive">
                                    <table class="table mb-4">
                                        <thead>
                                            <tr>
                                                <th>Mahasiswa</th>
                                                @foreach($kriterias as $kriteria)
                                                <th>{{ $kriteria->kode }}</th>
                                                @endforeach
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($mahasiswas as $mahasiswa)
                                            <tr>
                                                <td>{{ $mahasiswa->nama }}</td>
                                                @foreach ($weightedValues[$mahasiswa->id] as $value)
                                                <td>{{ number_format($value, 3, ',', ',') }}</td>
                                                @endforeach
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                <span class="card-title fw-semibold">Nilai Preferensi</span>
                                <div class="table-responsive">
                                    <table class="table mb-4">
                                        <thead>
                                            <tr>
                                                <th>Mahasiswa</th>
                                                <th>Nilai</th>
                                                <th>Ranking</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @php
                                            // Menghitung peringkat berdasarkan nilai preferensi
                                            $sortedPreferences = $preferenceValues;
                                            arsort($sortedPreferences); // Urutkan nilai dari yang tertinggi
                                            $rankings = [];
                                            $currentRank = 1;
                                            foreach ($sortedPreferences as $id => $value) {
                                            $rankings[$id] = $currentRank++;
                                            }
                                            @endphp
                                            @foreach ($mahasiswas as $mahasiswa)
                                            <tr>
                                                <td>{{ $mahasiswa->nama }}</td>
                                                <td>{{ number_format($preferenceValues[$mahasiswa->id], 3, ',', ',')
                                                    }}
                                                </td>
                                                <td>{{ $rankings[$mahasiswa->id] ?? '-' }}</td>
                                            </tr>
                                            @endforeach
                                        </tbody>

                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="tab-pane fade" id="navs-top-bwm-smart-promethee" role="tabpanel">
                <div class="row">
                    <div class="col-lg-12 order-0">
                        <div class="card border-0 shadow mb-4">
                            <div class="card-body">
                                @php
                                // Hitung total nilai untuk setiap kriteria
                                $totalValues = \App\Models\Kriteria::whereIn('kode',
                                $kriterias->pluck('kode'))->pluck('nilai', 'id')->toArray();

                                // Hitung Matriks Perbandingan
                                $comparisons = [];
                                foreach ($kriterias as $kriteria) {
                                $comparisons[$kriteria->id] = [];
                                foreach ($kriterias as $c) {
                                $comparisons[$kriteria->id][$c->id] = $totalValues[$c->id] /
                                $totalValues[$kriteria->id];
                                }
                                }

                                // Hitung total baris
                                $rowSums = [];
                                foreach ($kriterias as $kriteria) {
                                $rowSums[$kriteria->id] = array_sum($comparisons[$kriteria->id]);
                                }

                                // Hitung bobot kriteria menggunakan BWM
                                $bobotKriteria = [];
                                foreach ($kriterias as $kriteria) {
                                $bobotKriteria[$kriteria->id] = 0;
                                foreach ($kriterias as $c) {
                                $bobotKriteria[$kriteria->id] += $totalValues[$c->id] / $totalValues[$kriteria->id];
                                }
                                $bobotKriteria[$kriteria->id] = 1 / $bobotKriteria[$kriteria->id];
                                }

                                // Normalisasi bobot kriteria
                                $sumBobot = array_sum($bobotKriteria);
                                foreach ($bobotKriteria as $id => $value) {
                                $bobotKriteria[$id] = $value / $sumBobot;
                                }

                                // Hitung nilai eigen
                                $eigenValues = [];
                                $lambdaMax = 0;
                                $numberOfKriterias = count($kriterias);
                                foreach ($kriterias as $kriteria) {
                                $eigenValues[$kriteria->id] = $rowSums[$kriteria->id] *
                                $bobotKriteria[$kriteria->id];
                                $lambdaMax += $eigenValues[$kriteria->id];
                                }

                                // Hitung CI dan CR
                                $CI = ($lambdaMax - $numberOfKriterias) / ($numberOfKriterias - 1);

                                // Indeks Acak (RI) berdasarkan jumlah kriteria
                                $RIs = [0, 0 , 0, 0.58, 0.90, 1.12, 1.24, 1.32, 1.41, 1.45, 1.49];
                                $RI = $RIs[$numberOfKriterias] ?? 0;
                                $CR = $CI / $RI;

                                // Tentukan apakah konsisten atau tidak
                                $isConsistent = $CR <= 0.1; @endphp <h6 class="card-title fw-semibold">Best Worst
                                    Method
                                    </h6>
                                    <hr>
                                    <span class="card-title fw-semibold">Nilai dari Setiap Kriteria</span>
                                    <div class="table-responsive">
                                        <table class="table mb-4">
                                            <thead>
                                                <tr>
                                                    @foreach ($kriterias as $kriteria)
                                                    <th>{{ $kriteria->kode }}</th>
                                                    @endforeach
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    @foreach ($kriterias as $kriteria)
                                                    <td>{{ $kriteria->nilai }}</td>
                                                    @endforeach
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>

                                    <span class="card-title fw-semibold">Perbandingan Kriteria</span>
                                    <div class="table-responsive">
                                        <table class="table mb-4">
                                            <thead>
                                                <tr>
                                                    <th>Kriteria</th>
                                                    @foreach ($kriterias as $kriteria)
                                                    <th>{{ $kriteria->kode }}</th>
                                                    @endforeach
                                                    <th>Total</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($kriterias as $kriteria)
                                                <tr>
                                                    <td>{{ $kriteria->kode }}</td>
                                                    @foreach ($kriterias as $c)
                                                    <td>{{ number_format($comparisons[$kriteria->id][$c->id], 3,
                                                        ',',
                                                        '') }}
                                                    </td>
                                                    @endforeach
                                                    <td>{{ number_format($rowSums[$kriteria->id], 3, ',', '') }}
                                                    </td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>

                                    <span class="card-title fw-semibold">Bobot Akhir Kriteria</span>
                                    <div class="table-responsive">
                                        <table class="table mb-4">
                                            <thead>
                                                <tr>
                                                    <th>Kriteria</th>
                                                    @foreach ($kriterias as $kriteria)
                                                    <th>{{ $kriteria->kode }}</th>
                                                    @endforeach
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>Bobot</td>
                                                    @foreach ($kriterias as $kriteria)
                                                    <td>{{ number_format($bobotKriteria[$kriteria->id], 3, ',', '')
                                                        }}
                                                    </td>
                                                    @endforeach
                                                </tr>
                                            </tbody>
                                            <tfoot style="display: none;">
                                                <tr>
                                                    <th>Eigen Value</th>
                                                    @foreach ($kriterias as $kriteria)
                                                    <th>{{ number_format($eigenValues[$kriteria->id], 3, ',', '') }}
                                                    </th>
                                                    @endforeach
                                                </tr>
                                                <tr>
                                                    <th>Lambda Max</th>
                                                    <th colspan="{{ count($kriterias) }}">{{
                                                        number_format($lambdaMax,
                                                        4,
                                                        ',', '') }}</th>
                                                </tr>
                                                <tr>
                                                    <th>Consistency Index</th>
                                                    <th colspan="{{ count($kriterias) }}">{{ number_format($CI, 3,
                                                        ',',
                                                        '')
                                                        }}</th>
                                                </tr>
                                                <tr>
                                                    <th>Ratio Index</th>
                                                    <th colspan="{{ count($kriterias) }}">{{ number_format($RI, 3,
                                                        ',',
                                                        '')
                                                        }}</th>
                                                </tr>
                                                <tr>
                                                    <th>Consistency Ratio</th>
                                                    <th>{{ number_format($CR, 3, ',', '') }}</th>
                                                    <th colspan="{{ count($kriterias) - 1 }}">{{ $isConsistent ?
                                                        'Konsisten'
                                                        : 'Tidak Konsisten' }}</th>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-12 order-0">
                        <div class="card border-0 shadow mb-4">
                            <div class="card-body">
                                <h6 class="card-title fw-semibold">SMART</h6>
                                <hr>
                                <span class="card-title fw-semibold">Nilai dari Setiap Alternatif</span>
                                <div class="table-responsive">
                                    <table class="table mb-4">
                                        <thead>
                                            <tr>
                                                <th>Mahasiswa</th>
                                                @foreach($kriterias as $kriteria)
                                                <th>{{ $kriteria->kode }}</th>
                                                @endforeach
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($mahasiswas as $mahasiswa)
                                            <tr>
                                                <td>{{ $mahasiswa->nama }}</td>
                                                @php
                                                // Ambil data kriteria mahasiswa
                                                $kriteria_mahasiswas =
                                                \App\Models\KriteriaMahasiswa::where('mahasiswa_id',
                                                $mahasiswa->id)->get();
                                                @endphp
                                                @foreach ($kriteria_mahasiswas as $km)
                                                <td>{{ $km->subkriteria->nilai }}</td>
                                                @endforeach
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                <span class="card-title fw-semibold">Nilai Utilitas</span>
                                <div class="table-responsive">
                                    <table class="table mb-4">
                                        <thead>
                                            <tr>
                                                <th>Mahasiswa</th>
                                                @foreach($kriterias as $kriteria)
                                                <th>{{ $kriteria->kode }}</th>
                                                @endforeach
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($mahasiswas as $mahasiswa)
                                            <tr>
                                                <td>{{ $mahasiswa->nama }}</td>
                                                @foreach ($normalizedValuesSmart[$mahasiswa->id] as $value)
                                                <td>{{ number_format($value, 3, ',', ',') }}</td>
                                                @endforeach
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                <span class="card-title fw-semibold">Nilai Akhir</span>
                                <div class="table-responsive">
                                    <table class="table mb-4">
                                        <thead>
                                            <tr>
                                                <th>Mahasiswa</th>
                                                @foreach($kriterias as $kriteria)
                                                <th>{{ $kriteria->kode }}</th>
                                                @endforeach
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($mahasiswas as $mahasiswa)
                                            <tr>
                                                <td>{{ $mahasiswa->nama }}</td>
                                                @foreach ($weightedValuesSmart[$mahasiswa->id] as $value)
                                                <td>{{ number_format($value, 3, ',', ',') }}</td>
                                                @endforeach
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                <span class="card-title fw-semibold">Peringkat</span>
                                <div class="table-responsive">
                                    <table class="table mb-4">
                                        <thead>
                                            <tr>
                                                <th>Mahasiswa</th>
                                                <th>Nilai</th>
                                                <th>Ranking</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @php
                                            // Menghitung peringkat berdasarkan nilai preferensi
                                            $sortedPreferences = $preferenceValuesSmart;
                                            arsort($sortedPreferences); // Urutkan nilai dari yang tertinggi
                                            $rankings = [];
                                            $currentRank = 1;
                                            foreach ($sortedPreferences as $id => $value) {
                                            $rankings[$id] = $currentRank++;
                                            }
                                            @endphp
                                            @foreach ($mahasiswas as $mahasiswa)
                                            <tr>
                                                <td>{{ $mahasiswa->nama }}</td>
                                                <td>{{ number_format($preferenceValuesSmart[$mahasiswa->id], 3, ',',
                                                    ',')
                                                    }}
                                                </td>
                                                <td>{{ $rankings[$mahasiswa->id] ?? '-' }}</td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-12 order-0">
                        <div class="card border-0 shadow mb-4">
                            <div class="card-body">
                                <div class="row mb-4 align-items-center justify-content-between">
                                    <div class="col-auto">
                                        <h5 class="card-title fw-semibold">PROMETHEE</h5>
                                    </div>
                                </div>
                                <hr style="margin-top: -20px;">

                                <span class="card-title fw-semibold mb-4">Nilai Preferensi Kriteria</span>
                                <div class="table-responsive mb-5">
                                    <table class="table mb-4">
                                        <thead>
                                            <tr>
                                                <th class="align-middle" rowspan="2">Kriteria</th>
                                                @foreach ($mahasiswas as $m1)
                                                @foreach ($mahasiswas as $m2)
                                                @if ($m1->id !== $m2->id)
                                                <th colspan="2">({{ $m1->id }}, {{ $m2->id }})</th>
                                                @endif
                                                @endforeach
                                                @endforeach
                                            </tr>
                                            <tr>
                                                @foreach ($mahasiswas as $m1)
                                                @foreach ($mahasiswas as $m2)
                                                @if ($m1->id !== $m2->id)
                                                <th>d = ({{ $m1->id }} - {{ $m2->id }})</th>
                                                <th>H(d)</th>
                                                @endif
                                                @endforeach
                                                @endforeach
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($kriterias as $kriteria)
                                            <tr>
                                                <td>{{ $kriteria->kode }}</td>
                                                @foreach ($mahasiswas as $m1)
                                                @foreach ($mahasiswas as $m2)
                                                @if ($m1->id !== $m2->id)
                                                @php
                                                $np_smart = $weightedValuesSmart[$m1->id][$kriteria->id] -
                                                $weightedValuesSmart[$m2->id][$kriteria->id];
                                                @endphp
                                                <td>{{ number_format($np_smart, 3, ',', '.') }}</td>
                                                <td>
                                                    @if ($np_smart <= 0) 0 @else {{ number_format($np_smart, 3, ','
                                                        , '.' ) }} @endif </td>
                                                        @endif
                                                        @endforeach
                                                        @endforeach
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                <span class="card-title fw-semibold">Nilai Preferensi Multikriteria</span>
                                <div class="table-responsive mb-5">
                                    <table class="table mb-4">
                                        <thead>
                                            <tr>
                                                <th></th>
                                                @foreach ($mahasiswas as $mahasiswa)
                                                <th>{{ $mahasiswa->id }}</th>
                                                @endforeach
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($mahasiswas as $mahasiswa1)
                                            <tr>
                                                <td>{{ $mahasiswa1->id }}</td>
                                                @foreach ($mahasiswas as $mahasiswa2)
                                                @if ($mahasiswa1->id !== $mahasiswa2->id)
                                                <td>
                                                    {{
                                                    number_format($pmSmart[$mahasiswa1->id][$mahasiswa2->id]
                                                    ?? '-', 3, ',', '.') }}
                                                </td>
                                                @else
                                                <td class="bg-primary text-white">-</td>
                                                @endif
                                                @endforeach
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                <span class="card-title fw-semibold">Leaving Flow dan Entering Flow</span>
                                <div class="table-responsive">
                                    <table class="table mb-4">
                                        <thead>
                                            <tr>
                                                <th>Mahasiswa</th>
                                                <th>Leaving Flow</th>
                                                <th>Entering Flow</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($mahasiswas as $mahasiswa)
                                            <tr>
                                                <td>{{ $mahasiswa->nama }}</td>
                                                <td>{{ number_format($total_leaving_flow_smart[$mahasiswa->id] ?? 0, 3,
                                                    ',',
                                                    '-') }}</td>
                                                <td>{{ number_format($total_entering_flow_smart[$mahasiswa->id] ?? 0,
                                                    3, ',',
                                                    '-') }}</td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                <span class="card-title fw-semibold">Net Flow dan Ranking</span>
                                <div class="table-responsive">
                                    <table class="table mb-4">
                                        <thead>
                                            <tr>
                                                <th>Mahasiswa</th>
                                                <th>Net Flow</th>
                                                <th>Ranking</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($sorted_mahasiswas_smart as $data)
                                            <tr>
                                                <td>{{ $data['mahasiswa']->nama }}</td>
                                                <td>{{ number_format($data['net_flow_smart'], 3, ',', ',') }}</td>
                                                <td>{{ $data['ranking_smart'] }}</td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app>