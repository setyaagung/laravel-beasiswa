<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>HASIL SELEKSI PENERIMA BEASISWA</title>
    <link rel="shortcut icon" href="{{ asset('assets/img/logo.png') }}" type="image/x-icon">
    <style>
        /* Global Styles */
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }

        .text-center {
            text-align: center;
        }

        .font-weight-bold {
            font-weight: bold;
        }

        /* Table Styles */
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
            margin-top: 10px;
        }

        table th,
        table td {
            border: 1px solid black;
            padding: 8px;
            text-align: left;
        }

        table th {
            background-color: #f2f2f2;
        }

        h3 {
            text-decoration: underline;
            -webkit-text-decoration-color: black;
            text-decoration-color: black;
            text-transform: uppercase;
        }
    </style>
</head>

<body>
    <table>
        <tr>
            <td style="border: none;width:20%;">
                <img src="{{ public_path('assets/img/logo.png') }}" style="width: 75%;">
            </td>
            <td style="border: none;width:60%;">
                <div class="text-center" style="margin-top: -30px;">
                    <p class="font-weight-bold" style="font-size: 18px;margin-bottom: -20px;">
                        SEKOLAH TINGGI ILMU EKONOMI
                    </p>
                    <p class="font-weight-bold" style="font-size: 22px;">CENDEKIA KARYA UTAMA</p>
                    <p style="font-size: 14px;margin-top: -15px;margin-bottom: -10px">
                        Jl. Tegalsari Raya No. 102 Semarang Telp./Fax. (024) 67440587
                        <br>
                        Website : www.stiecendekiaku.ac.id / www.cendekiaku.com
                        <br>
                        Email : info@cendekiaku.com / admin@cendekiaku.com
                    </p>
                </div>
            </td>
            <td style="border: none;width:20%;"></td>
        </tr>
    </table>

    <hr style="border: 2px solid black;">
    <hr style="border: 1px solid black;margin-top: -6px;">

    <div class="text-center">
        <h3><u>HASIL SELEKSI {{ $beasiswa->nama }}</u></h3>
    </div>

    <table style="font-size: 12px;">
        <thead>
            <tr>
                <th>NIK</th>
                <th>Mahasiswa</th>
                <th>Ranking</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($sorted_mahasiswas_smart as $data)
            <tr>
                <td>{{ $data['mahasiswa']->nik }}</td>
                <td>{{ $data['mahasiswa']->nama }}</td>
                <td>{{ $data['ranking_smart'] }}</td>
                <td>
                    @if ($data['ranking_smart'] > $beasiswa->kuota)
                    TIDAK LOLOS
                    @else
                    LOLOS
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>

</html>