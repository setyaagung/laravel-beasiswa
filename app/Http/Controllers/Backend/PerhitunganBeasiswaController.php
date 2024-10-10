<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Beasiswa;
use App\Models\Kriteria;
use App\Models\KriteriaBeasiswa;
use App\Models\KriteriaMahasiswa;
use App\Models\Mahasiswa;
use Illuminate\Http\Request;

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
        // Ambil data kriteria beasiswa
        $kriteria_beasiswas = KriteriaBeasiswa::where('beasiswa_id', $beasiswa->id)->get();

        $nilai_gap_mahasiswas = [];

        foreach ($mahasiswas as $mahasiswa) {
            $nilai_gap_mahasiswa = [];
            $kriteria_mahasiswas = KriteriaMahasiswa::where('mahasiswa_id', $mahasiswa->id)->get();

            foreach ($kriteria_mahasiswas as $km) {
                $kriteria_beasiswa = $kriteria_beasiswas->where('kriteria_id', $km->kriteria_id)->first();
                if ($kriteria_beasiswa) {
                    $nilai_gap = $km->subkriteria->nilai - $kriteria_beasiswa->subkriteria->nilai;
                    $hasil_gap = $this->calculateGap($nilai_gap);
                    $bobot = $kriterias->where('id', $km->kriteria_id)->first()->bobot;
                    $nilai_gap_mahasiswa[$km->kriteria_id] = $hasil_gap * $bobot;
                } else {
                    $nilai_gap_mahasiswa[$km->kriteria_id] = '-';
                }
            }
            $nilai_gap_mahasiswas[$mahasiswa->id] = $nilai_gap_mahasiswa;
        }

        $preferensi_mahasiswas = [];
        // Hitung nilai preferensi multikriteria
        foreach ($mahasiswas as $m1) {
            foreach ($mahasiswas as $m2) {
                if ($m1->id !== $m2->id) {
                    $total_preferensi = 0;
                    $jumlah_kriteria = $kriterias->count();

                    foreach ($kriterias as $kriteria) {
                        $p1 = $nilai_gap_mahasiswas[$m1->id][$kriteria->id] ?? 0;
                        $p2 = $nilai_gap_mahasiswas[$m2->id][$kriteria->id] ?? 0;
                        $preferensi_kriteria = ($p1 > $p2) ? 1 : 0;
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
        arsort($net_flow); // Mengurutkan net flow dalam urutan menurun
        $rank = 1;
        $ranking = [];
        foreach ($net_flow as $mahasiswa_id => $flow) {
            $ranking[$mahasiswa_id] = $rank++;
        }
        // Siapkan data mahasiswa yang diurutkan berdasarkan ranking
        $sorted_mahasiswas = [];
        foreach ($ranking as $mahasiswa_id => $rank) {
            $mahasiswa = $mahasiswas->firstWhere('id', $mahasiswa_id);
            $sorted_mahasiswas[] = [
                'mahasiswa' => $mahasiswa,
                'net_flow' => $net_flow[$mahasiswa_id],
                'ranking' => $rank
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
            $column_values = array_column($weighted_normalized_matrix, $j);
            $ideal_positive[] = max($column_values); // Semua kriteria dianggap benefit
            $ideal_negative[] = min($column_values); // Semua kriteria dianggap benefit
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

        // Langkah 6: Menghitung skor preferensi
        $preference_scores = [];
        foreach ($distances_positive as $i => $distance_positive) {
            $distance_negative = $distances_negative[$i];
            $preference_scores[] = $distance_negative / ($distance_positive + $distance_negative);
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

        // Mengurutkan berdasarkan Copeland Score (dari yang tertinggi)
        usort($rankings, function ($a, $b) {
            return $b['copeland_score'] <=> $a['copeland_score'];
        });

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
                $normalizedValue = $km->subkriteria->nilai / $km->subkriteria->max('nilai');
                $weightedValue = $normalizedValue * $km->kriteria->bobot;

                $normalized_matrix_saw[] = $normalizedValue;
                $weighted_saw[] = $weightedValue;
                $totalValueSAW += $weightedValue;
            }

            $normalizedValues[$mahasiswa->id] = $normalized_matrix_saw;
            $weightedValues[$mahasiswa->id] = $weighted_saw;
            $preferenceValues[$mahasiswa->id] = $totalValueSAW;
        }

        // Sort students by preference values in descending order
        $rankedMahasiswas = $mahasiswas->sortByDesc(function ($mahasiswa) use ($preferenceValues) {
            return $preferenceValues[$mahasiswa->id];
        });

        return view('backend.perhitungan.show', \compact(
            'beasiswa',
            'mahasiswas',
            'kriterias',
            'kriteria_beasiswas',
            'nilai_gap_mahasiswas',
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
            'rankedMahasiswas'
        ));
    }

    public function calculateGap($nilai_gap)
    {
        switch ($nilai_gap) {
            case 0:
                return 5;
            case 1:
                return 4.5;
            case -1:
                return 4;
            case 2:
                return 3.5;
            case -2:
                return 3;
            case 3:
                return 2.5;
            case -3:
                return 2;
            case 4:
                return 1.5;
            case -4:
                return 1;
            default:
                return 5 - abs($nilai_gap) * 0.5;
        }
    }
}
