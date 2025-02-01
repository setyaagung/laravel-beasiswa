<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Beasiswa;
use App\Models\Kriteria;
use App\Models\KriteriaMahasiswa;
use App\Models\Mahasiswa;
use Barryvdh\DomPDF\Facade\Pdf;
use DB;

class PerhitunganBeasiswaController extends Controller
{
    public function index()
    {
        $beasiswas = Beasiswa::orderBy('tahun_ajaran_id', 'DESC')->get();
        return view('backend.perhitungan.index', \compact('beasiswas'));
    }

    public function show($id)
    {
        $beasiswa = Beasiswa::findOrFail($id);
        $mahasiswas = Mahasiswa::where('tahun_ajaran_id', $beasiswa->tahun_ajaran_id)->get();
        //ambil kriteria
        $kriterias = Kriteria::orderBy('kode', 'ASC')->get();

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

        $nilai_mahasiswas = [];
        foreach ($mahasiswas as $mahasiswa) {
            $nilai_mahasiswa = [];
            $kriteria_mahasiswas = KriteriaMahasiswa::where('mahasiswa_id', $mahasiswa->id)->get();

            foreach ($kriteria_mahasiswas as $km) {
                $nilai = $km->subkriteria->nilai;
                $bobot = $kriterias->where('id', $km->kriteria_id)->first()->bobot;
                $nilai_mahasiswa[$km->kriteria_id] = $nilai * $bobot;
            }
            $nilai_mahasiswas[$mahasiswa->id] = $nilai_mahasiswa;
        }

        $preferensi_mahasiswas = [];
        // Hitung nilai preferensi multikriteria
        foreach ($mahasiswas as $m1) {
            foreach ($mahasiswas as $m2) {
                if ($m1->id !== $m2->id) {
                    $total_preferensi = 0;
                    $jumlah_kriteria = $kriterias->count();

                    foreach ($kriterias as $kriteria) {
                        $p1 = $nilai_mahasiswas[$m1->id][$kriteria->id] ?? 0;
                        $p2 = $nilai_mahasiswas[$m2->id][$kriteria->id] ?? 0;
                        $pk = $p1 - $p2;
                        if ($pk <= 0) {
                            $preferensi_kriteria = 0;
                        } else {
                            $preferensi_kriteria = $pk;
                        }
                        $total_preferensi += $preferensi_kriteria;
                    }

                    $indeks_preferensi = $total_preferensi / $jumlah_kriteria;
                    $preferensi_mahasiswas[$m1->id][$m2->id] = $indeks_preferensi;
                }
            }
        }

        // Leaving Flow
        $total_leaving_flow = [];
        foreach ($mahasiswas as $m1) {
            $total_preferensi = 0;
            $jumlah_kriteria = $kriterias->count();

            foreach ($mahasiswas as $m2) {
                if ($m1->id !== $m2->id) {
                    $total_preferensi += $preferensi_mahasiswas[$m1->id][$m2->id] ?? 0;
                }
            }

            // Periksa jumlah_kriteria untuk menghindari pembagian dengan nol
            $total_leaving_flow[$m1->id] = $jumlah_kriteria > 1 ? ($total_preferensi / ($jumlah_kriteria - 1)) : 0;
        }

        // Entering Flow
        $total_entering_flow = [];
        foreach ($mahasiswas as $m2) {
            $total_entering = 0;
            $jumlah_kriteria = $kriterias->count();

            foreach ($mahasiswas as $m1) {
                if ($m1->id !== $m2->id) {
                    $total_entering += $preferensi_mahasiswas[$m1->id][$m2->id] ?? 0;
                }
            }

            // Periksa jumlah_kriteria untuk menghindari pembagian dengan nol
            $total_entering_flow[$m2->id] = $jumlah_kriteria > 1 ? ($total_entering / ($jumlah_kriteria - 1)) : 0;
        }

        // Hitung net flow untuk setiap mahasiswa
        $net_flow = [];
        foreach ($mahasiswas as $mahasiswa) {
            $leaving_flow = $total_leaving_flow[$mahasiswa->id] ?? 0;
            $entering_flow = $total_entering_flow[$mahasiswa->id] ?? 0;
            $net_flow[$mahasiswa->id] = $leaving_flow - $entering_flow;
        }

        // Hitung ranking berdasarkan net flow
        arsort($net_flow);
        $ranking = [];
        $rank = 1;

        // Menetapkan ranking berdasarkan nilai net flow
        foreach ($net_flow as $mahasiswa_id => $flow) {
            // Jika mahasiswa memiliki nilai yang sama, tetap gunakan ranking yang sama
            if (!isset($ranking[$mahasiswa_id])) {
                $ranking[$mahasiswa_id] = $rank;
            }
            $rank++;
        }

        // Siapkan data mahasiswa berdasarkan urutan awal
        $sorted_mahasiswas = [];
        foreach ($mahasiswas as $mahasiswa) {
            $mahasiswa_id = $mahasiswa->id;
            $sorted_mahasiswas[] = [
                'mahasiswa' => $mahasiswa,
                'net_flow' => $net_flow[$mahasiswa_id] ?? null, // Handle jika id tidak ada
                'ranking' => $ranking[$mahasiswa_id] ?? null // Handle jika id tidak ada
            ];
        }
        //TOPSIS
        // Langkah 1: Menghitung matriks keputusan ternormalisasi
        $decision_matrix = [];
        foreach ($mahasiswas as $mahasiswa) {
            $kriteria_mahasiswas = \App\Models\KriteriaMahasiswa::where('mahasiswa_id', $mahasiswa->id)->get();
            $row = [];
            foreach ($kriteria_mahasiswas as $km) {
                $kriteria_mahasiswa = $kriteria_mahasiswas->where('kriteria_id', $km->kriteria_id)->first();
                if ($kriteria_mahasiswa) {
                    $nilai = $kriteria_mahasiswa->subkriteria->nilai;
                    $row[] = $nilai; // Gunakan nilai asli untuk normalisasi
                } else {
                    $row[] = 0; // Jika tidak ada nilai, masukkan nilai default
                }
            }
            $decision_matrix[] = $row;
        }

        // Langkah 2: Menghitung nilai pembagi untuk setiap kriteria
        $divisors = [];
        $num_criteria = count($kriterias);
        // Menghitung pembagi untuk setiap kriteria
        for ($j = 0; $j < $num_criteria; $j++) {
            // Mengambil nilai kolom ke-j
            $column_values = array_column($decision_matrix, $j);
            // Hitung jumlah kuadrat dari nilai-nilai di kolom
            $sum_square = array_sum(array_map(function ($item) {
                return pow($item, 2);
            }, $column_values));
            // Hitung nilai pembagi
            $divisors[$j] = sqrt($sum_square);
        }
        // Normalisasi matriks keputusan
        $normalized_matrix = [];
        foreach ($decision_matrix as $i => $row) {
            $normalized_row = [];
            foreach ($row as $j => $value) {
                $normalized_value = $value / $divisors[$j];
                $normalized_row[] = $normalized_value;
            }
            $normalized_matrix[] = $normalized_row;
        }

        // Langkah 3: Menghitung matriks ternormalisasi dan terbobot
        $weighted_normalized_matrix = [];
        foreach ($normalized_matrix as $i => $row) {
            $weighted_row = [];
            foreach ($row as $j => $value) {
                // Ambil bobot kriteria dari objek $kriterias
                $bobot_kriteria = $kriterias[$j]->bobot ?? 1;
                // Hitung nilai normalisasi terbobot
                $weighted_value = $value * $bobot_kriteria;
                $weighted_row[] = $weighted_value;
            }
            $weighted_normalized_matrix[] = $weighted_row;
        }
        // Langkah 4: Menentukan solusi ideal positif dan solusi ideal negatif
        $ideal_positive = [];
        $ideal_negative = [];

        foreach ($kriterias as $j => $kriteria) {
            // Ambil nilai dari kolom j pada matriks weighted normalized
            $column_values = array_column($weighted_normalized_matrix, $j);

            if (!empty($column_values)) {
                // Pastikan kolom tidak kosong sebelum menghitung nilai max dan min
                $ideal_positive[] = max($column_values); // Solusi ideal positif
                $ideal_negative[] = min($column_values); // Solusi ideal negatif
            } else {
                // Jika kolom kosong, tambahkan nilai default
                $ideal_positive[] = 0; // Default solusi ideal positif
                $ideal_negative[] = 0; // Default solusi ideal negatif
            }
        }

        // Langkah 5: Menghitung jarak terhadap solusi ideal positif dan negatif
        $distances_positive = [];
        $distances_negative = [];
        foreach ($weighted_normalized_matrix as $i => $row) {
            $sum_positive = 0;
            $sum_negative = 0;
            foreach ($row as $j => $value) {
                $sum_positive += pow($value - $ideal_positive[$j], 2);
                $sum_negative += pow($value - $ideal_negative[$j], 2);
            }
            $distances_positive[] = sqrt($sum_positive);
            $distances_negative[] = sqrt($sum_negative);
        }

        // Langkah 6: Menghitung skor preferensi dan ranking
        $preference_scores = [];
        foreach ($distances_positive as $i => $distance_positive) {
            $distance_negative = $distances_negative[$i];
            $preference_scores[] = ($distance_positive + $distance_negative) != 0
                ? $distance_negative / ($distance_positive + $distance_negative)
                : 0;
        }

        // Langkah 7: Membandingkan setiap alternatif dengan alternatif lainnya untuk menghitung Copeland Score
        $wins = array_fill(0, count($preference_scores), 0);
        $losses = array_fill(0, count($preference_scores), 0);

        for ($i = 0; $i < count($preference_scores); $i++) {
            for ($j = 0; $j < count($preference_scores); $j++) {
                if ($i != $j) {
                    if ($preference_scores[$i] > $preference_scores[$j]) {
                        $wins[$i]++;
                    } elseif ($preference_scores[$i] < $preference_scores[$j]) {
                        $losses[$i]++;
                    }
                }
            }
        }

        // Menghitung Copeland Score
        $copeland_scores = [];
        for ($i = 0; $i < count($preference_scores); $i++) {
            $copeland_scores[] = $wins[$i] - $losses[$i];
        }

        // Membuat array asosiasi untuk mahasiswa, Preferensi Skor, dan Copeland Score
        $rankings = [];
        foreach ($mahasiswas as $i => $mahasiswa) {
            $rankings[] = [
                'mahasiswa' => $mahasiswa->nama,
                'preference_score' => $preference_scores[$i],
                'copeland_score' => $copeland_scores[$i]
            ];
        }

        // Menghitung peringkat berdasarkan Copeland Score
        $copeland_scores = array_column($rankings, 'copeland_score');
        arsort($copeland_scores); // Urutkan skor dari yang tertinggi
        $rankingss = [];
        $currentRank = 1;
        foreach ($copeland_scores as $index => $score) {
            $rankingss[$index] = $currentRank++;
        }

        // Menambahkan ranking ke array $rankings
        foreach ($rankings as $i => &$ranking) {
            $ranking['ranking'] = $rankingss[$i] ?? 0;
        }


        //SAW
        // Initialize arrays to store normalized values
        $normalizedValues = [];
        $weightedValues = [];
        $preferenceValues = [];

        foreach ($mahasiswas as $mahasiswa) {
            // Retrieve student criteria data
            $kriteria_mahasiswas = KriteriaMahasiswa::where('mahasiswa_id', $mahasiswa->id)->get();

            // Normalize values
            $normalized_matrix_saw = [];
            $weighted_saw = [];
            $totalValueSAW = 0;
            foreach ($kriteria_mahasiswas as $km) {
                $max_nilai = DB::table('subkriteria as s')
                    ->join('kriteria_mahasiswa as km', 's.id', '=', 'km.subkriteria_id')
                    ->join('mahasiswa as m', 'km.mahasiswa_id', '=', 'm.id')
                    ->where('km.kriteria_id', $km->kriteria_id)
                    ->where('m.tahun_ajaran_id', $beasiswa->tahun_ajaran_id) // Filter berdasarkan tahun ajaran
                    ->groupBy('km.kriteria_id')
                    ->select('km.kriteria_id', DB::raw('MAX(s.nilai) as nilai_maksimum'))
                    ->get();

                $max = $max_nilai->first()->nilai_maksimum;

                $normalizedValue = $km->subkriteria->nilai / $max;
                $weightedValue = $normalizedValue * $km->kriteria->bobot;

                $normalized_matrix_saw[] = $normalizedValue;
                $weighted_saw[] = $weightedValue;
                $totalValueSAW += $weightedValue;
            }

            $normalizedValues[$mahasiswa->id] = $normalized_matrix_saw;
            $weightedValues[$mahasiswa->id] = $weighted_saw;
            $preferenceValues[$mahasiswa->id] = $totalValueSAW;
        }

        // Sort students by preference values in descending order SAW
        $rankedMahasiswas = $mahasiswas->sortByDesc(function ($mahasiswa) use ($preferenceValues) {
            return $preferenceValues[$mahasiswa->id];
        });

        //SMART
        $normalizedValuesSmart = [];
        $weightedValuesSmart = [];
        $preferenceValuesSmart = [];

        foreach ($mahasiswas as $mahasiswa) {
            // Retrieve student criteria data
            $kriteria_mahasiswas = KriteriaMahasiswa::where('mahasiswa_id', $mahasiswa->id)->get();

            // Normalize values
            $normalized_matrix_smart = [];
            $weighted_smart = [];
            $totalValueSmart = 0;
            foreach ($kriteria_mahasiswas as $km) {
                $max_nilai = DB::table('subkriteria as s')
                    ->join('kriteria_mahasiswa as km', 's.id', '=', 'km.subkriteria_id')
                    ->join('mahasiswa as m', 'km.mahasiswa_id', '=', 'm.id')
                    ->where('km.kriteria_id', $km->kriteria_id)
                    ->where('m.tahun_ajaran_id', $beasiswa->tahun_ajaran_id) // Filter berdasarkan tahun ajaran
                    ->groupBy('km.kriteria_id')
                    ->select('km.kriteria_id', DB::raw('MAX(s.nilai) as nilai_maksimum'))
                    ->get();
                $min_nilai = DB::table('subkriteria as s')
                    ->join('kriteria_mahasiswa as km', 's.id', '=', 'km.subkriteria_id')
                    ->join('mahasiswa as m', 'km.mahasiswa_id', '=', 'm.id')
                    ->where('km.kriteria_id', $km->kriteria_id)
                    ->where('m.tahun_ajaran_id', $beasiswa->tahun_ajaran_id) // Filter berdasarkan tahun ajaran
                    ->groupBy('km.kriteria_id')
                    ->select('km.kriteria_id', DB::raw('MIN(s.nilai) as nilai_minimum'))
                    ->get();
                $Cmax = $max_nilai->first()->nilai_maksimum;
                $Cmin = $min_nilai->first()->nilai_minimum;

                $normalizedValueSmart = ($km->subkriteria->nilai - $Cmin) / ($Cmax - $Cmin);
                $weightedValueSmart = $normalizedValueSmart * $km->kriteria->bobot;

                $normalized_matrix_smart[] = $normalizedValueSmart;
                $weighted_smart[$km->kriteria_id] = $weightedValueSmart;
                $totalValueSmart += $weightedValueSmart;
            }

            $normalizedValuesSmart[$mahasiswa->id] = $normalized_matrix_smart;
            $weightedValuesSmart[$mahasiswa->id] = $weighted_smart;
            $preferenceValuesSmart[$mahasiswa->id] = $totalValueSmart;
        }

        // Sort students by preference values in descending order
        $rankedMahasiswasSmart = $mahasiswas->sortByDesc(function ($mahasiswa) use ($preferenceValuesSmart) {
            return $preferenceValuesSmart[$mahasiswa->id];
        });

        $pmSmart = [];
        // Hitung nilai preferensi multikriteria single
        foreach ($mahasiswas as $m1) {
            foreach ($mahasiswas as $m2) {
                if ($m1->id !== $m2->id) {
                    $tp = 0;

                    foreach ($kriterias as $kriteria) {
                        $p1 = $weightedValuesSmart[$m1->id][$kriteria->id] ?? 0;
                        $p2 = $weightedValuesSmart[$m2->id][$kriteria->id] ?? 0;
                        //$preferensi_kriteria = ($p1 > $p2) ? 1 : 0;
                        $selisih = $p1 - $p2;
                        //$p = 1;
                        if ($selisih <= 0) {
                            $pk = 0;
                        } else {
                            $pk = $selisih;
                        }
                        $tp += $pk;
                    }

                    $ip = $tp / $jumlah_kriteria;
                    $pmSmart[$m1->id][$m2->id] = $ip;
                }
            }
        }

        //SMART
        // Leaving Flow smart
        $total_leaving_flow_smart = [];
        foreach ($mahasiswas as $m1) {
            $tp = 0;

            foreach ($mahasiswas as $m2) {
                if ($m1->id !== $m2->id) {
                    $tp += $pmSmart[$m1->id][$m2->id] ?? 0;
                }
            }

            // Periksa jumlah_kriteria untuk menghindari pembagian dengan nol
            $total_leaving_flow_smart[$m1->id] = $jumlah_kriteria > 1 ? ($tp / ($jumlah_kriteria - 1)) : 0;
        }

        // Entering Flow smart
        $total_entering_flow_smart = [];
        foreach ($mahasiswas as $m2) {
            $te = 0;

            foreach ($mahasiswas as $m1) {
                if ($m1->id !== $m2->id) {
                    $te += $pmSmart[$m1->id][$m2->id] ?? 0;
                }
            }

            // Periksa jumlah_kriteria untuk menghindari pembagian dengan nol
            $total_entering_flow_smart[$m2->id] = $jumlah_kriteria > 1 ? ($te / ($jumlah_kriteria - 1)) : 0;
        }

        // Hitung net flow untuk setiap mahasiswa
        $net_flow_smart = [];
        foreach ($mahasiswas as $mahasiswa) {
            $leaving_flow_smart = $total_leaving_flow_smart[$mahasiswa->id] ?? 0;
            $entering_flow_smart = $total_entering_flow_smart[$mahasiswa->id] ?? 0;
            $net_flow_smart[$mahasiswa->id] = $leaving_flow_smart - $entering_flow_smart;
        }

        // Simpan urutan asli mahasiswa_id
        $original_order_smart = array_keys($net_flow_smart);

        // Hitung ranking berdasarkan net flow
        arsort($net_flow_smart); // Mengurutkan net flow dalam urutan menurun
        $rank_smart = 1;
        $ranking_smart = [];
        foreach ($net_flow_smart as $mahasiswa_id => $flow) {
            $ranking_smart[$mahasiswa_id] = $rank_smart++;
        }
        // Siapkan data mahasiswa yang diurutkan berdasarkan ranking
        $sorted_mahasiswas_smart = [];
        //ranking tanpa diurutkan
        foreach ($original_order_smart as $mahasiswa_id) {
            $mahasiswa = $mahasiswas->firstWhere('id', $mahasiswa_id);
            $sorted_mahasiswas_smart[] = [
                'mahasiswa' => $mahasiswa,
                'net_flow_smart' => $net_flow_smart[$mahasiswa_id],
                'ranking_smart' => $ranking_smart[$mahasiswa_id] ?? null // Menggunakan nilai ranking jika ada
            ];
        }

        return view('backend.perhitungan.show', \compact(
            'beasiswa',
            'mahasiswas',
            'kriterias',
            'best',
            'worst',
            'bValues',
            'wValues',
            'minMaxValues',
            'bobotValues',
            'selisihTotal',
            'nilai_mahasiswas',
            'preferensi_mahasiswas',
            'total_leaving_flow',
            'total_entering_flow',
            'net_flow',
            'sorted_mahasiswas',
            'divisors',
            'normalized_matrix',
            'weighted_normalized_matrix',
            'ideal_positive',
            'ideal_negative',
            'distances_positive',
            'distances_negative',
            'preference_scores',
            'rankings',
            'normalizedValues',
            'weightedValues',
            'preferenceValues',
            'rankedMahasiswas',
            'normalizedValuesSmart',
            'weightedValuesSmart',
            'preferenceValuesSmart',
            'rankedMahasiswasSmart',
            'pmSmart',
            'total_leaving_flow_smart',
            'total_entering_flow_smart',
            'net_flow_smart',
            'sorted_mahasiswas_smart',
        ));
    }

    public function print($id)
    {
        $beasiswa = Beasiswa::findOrFail($id);
        $mahasiswas = Mahasiswa::where('tahun_ajaran_id', $beasiswa->tahun_ajaran_id)->get();
        //ambil kriteria
        $kriterias = Kriteria::orderBy('kode', 'ASC')->get();

        //SMART
        $normalizedValuesSmart = [];
        $weightedValuesSmart = [];
        $preferenceValuesSmart = [];

        foreach ($mahasiswas as $mahasiswa) {
            // Retrieve student criteria data
            $kriteria_mahasiswas = KriteriaMahasiswa::where('mahasiswa_id', $mahasiswa->id)->get();

            // Normalize values
            $normalized_matrix_smart = [];
            $weighted_smart = [];
            $totalValueSmart = 0;
            foreach ($kriteria_mahasiswas as $km) {
                $max_nilai = DB::table('subkriteria as s')
                    ->join('kriteria_mahasiswa as km', 's.id', '=', 'km.subkriteria_id')
                    ->join('mahasiswa as m', 'km.mahasiswa_id', '=', 'm.id')
                    ->where('km.kriteria_id', $km->kriteria_id)
                    ->where('m.tahun_ajaran_id', $beasiswa->tahun_ajaran_id) // Filter berdasarkan tahun ajaran
                    ->groupBy('km.kriteria_id')
                    ->select('km.kriteria_id', DB::raw('MAX(s.nilai) as nilai_maksimum'))
                    ->get();
                $min_nilai = DB::table('subkriteria as s')
                    ->join('kriteria_mahasiswa as km', 's.id', '=', 'km.subkriteria_id')
                    ->join('mahasiswa as m', 'km.mahasiswa_id', '=', 'm.id')
                    ->where('km.kriteria_id', $km->kriteria_id)
                    ->where('m.tahun_ajaran_id', $beasiswa->tahun_ajaran_id) // Filter berdasarkan tahun ajaran
                    ->groupBy('km.kriteria_id')
                    ->select('km.kriteria_id', DB::raw('MIN(s.nilai) as nilai_minimum'))
                    ->get();
                $Cmax = $max_nilai->first()->nilai_maksimum;
                $Cmin = $min_nilai->first()->nilai_minimum;

                $normalizedValueSmart = ($km->subkriteria->nilai - $Cmin) / ($Cmax - $Cmin);
                $weightedValueSmart = $normalizedValueSmart * $km->kriteria->bobot;

                $normalized_matrix_smart[] = $normalizedValueSmart;
                $weighted_smart[$km->kriteria_id] = $weightedValueSmart;
                $totalValueSmart += $weightedValueSmart;
            }

            $normalizedValuesSmart[$mahasiswa->id] = $normalized_matrix_smart;
            $weightedValuesSmart[$mahasiswa->id] = $weighted_smart;
            $preferenceValuesSmart[$mahasiswa->id] = $totalValueSmart;
        }

        $pmSmart = [];
        $jumlah_kriteria = $kriterias->count();
        // Hitung nilai preferensi multikriteria single
        foreach ($mahasiswas as $m1) {
            foreach ($mahasiswas as $m2) {
                if ($m1->id !== $m2->id) {
                    $tp = 0;

                    foreach ($kriterias as $kriteria) {
                        $p1 = $weightedValuesSmart[$m1->id][$kriteria->id] ?? 0;
                        $p2 = $weightedValuesSmart[$m2->id][$kriteria->id] ?? 0;
                        //$preferensi_kriteria = ($p1 > $p2) ? 1 : 0;
                        $selisih = $p1 - $p2;
                        //$p = 1;
                        if ($selisih <= 0) {
                            $pk = 0;
                        } else {
                            $pk = $selisih;
                        }
                        $tp += $pk;
                    }

                    $ip = $tp / $jumlah_kriteria;
                    $pmSmart[$m1->id][$m2->id] = $ip;
                }
            }
        }

        //SMART
        // Leaving Flow smart
        $total_leaving_flow_smart = [];
        foreach ($mahasiswas as $m1) {
            $tp = 0;

            foreach ($mahasiswas as $m2) {
                if ($m1->id !== $m2->id) {
                    $tp += $pmSmart[$m1->id][$m2->id] ?? 0;
                }
            }

            // Periksa jumlah_kriteria untuk menghindari pembagian dengan nol
            $total_leaving_flow_smart[$m1->id] = $jumlah_kriteria > 1 ? ($tp / ($jumlah_kriteria - 1)) : 0;
        }

        // Entering Flow smart
        $total_entering_flow_smart = [];
        foreach ($mahasiswas as $m2) {
            $te = 0;

            foreach ($mahasiswas as $m1) {
                if ($m1->id !== $m2->id) {
                    $te += $pmSmart[$m1->id][$m2->id] ?? 0;
                }
            }

            // Periksa jumlah_kriteria untuk menghindari pembagian dengan nol
            $total_entering_flow_smart[$m2->id] = $jumlah_kriteria > 1 ? ($te / ($jumlah_kriteria - 1)) : 0;
        }

        // Hitung net flow untuk setiap mahasiswa
        $net_flow_smart = [];
        foreach ($mahasiswas as $mahasiswa) {
            $leaving_flow_smart = $total_leaving_flow_smart[$mahasiswa->id] ?? 0;
            $entering_flow_smart = $total_entering_flow_smart[$mahasiswa->id] ?? 0;
            $net_flow_smart[$mahasiswa->id] = $leaving_flow_smart - $entering_flow_smart;
        }

        // Simpan urutan asli mahasiswa_id
        //$original_order_smart = array_keys($net_flow_smart);

        // Hitung ranking berdasarkan net flow
        arsort($net_flow_smart); // Mengurutkan net flow dalam urutan menurun
        $rank_smart = 1;
        $ranking_smart = [];
        foreach ($net_flow_smart as $mahasiswa_id => $flow) {
            $ranking_smart[$mahasiswa_id] = $rank_smart++;
        }

        // Siapkan data mahasiswa berdasarkan ranking
        $sorted_mahasiswas_smart = [];
        foreach ($net_flow_smart as $mahasiswa_id => $flow) {
            $mahasiswa = $mahasiswas->firstWhere('id', $mahasiswa_id);
            $sorted_mahasiswas_smart[] = [
                'mahasiswa' => $mahasiswa,
                'net_flow_smart' => $flow,
                'ranking_smart' => $ranking_smart[$mahasiswa_id] ?? null // Pastikan nilai ranking ada
            ];
        }

        $pdf = Pdf::loadView('backend.perhitungan.print', \compact('sorted_mahasiswas_smart', 'beasiswa'));
        return $pdf->stream();
    }
}
