<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Jadwal Perkuliahan - {{ $nama_jadwal }}</title>
    <style>
        @page {
            size: A4 landscape;
            margin: 0.5cm;
        }
        body {
            font-family: Arial, sans-serif;
            font-size: 9pt;
            padding: 10px;
            margin: 0;
        }
        .header { text-align: center; margin-bottom: 5mm }
        .header h1 { margin: 0; font-size: 14pt }
        .header p  { margin: 2mm 0; font-size: 10pt }
        table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
            margin-bottom: 8mm;
        }
        th, td {
            border: 0.5pt solid #000;
            padding: 3px;
            text-align: center;
            word-wrap: break-word;
        }
        th { background: #f2f2f2; font-weight: bold }
        .matkul-info { padding: 2px; }
        .matkul-praktikum { background: #e6f7ff; }
        .footer { text-align: right; font-size: 8pt; }
        .ruangan-header { white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    </style>
</head>
<body>

    <div class="header">
        <h1>JADWAL PERKULIAHAN</h1>
        <p>PROGRAM STUDI TEKNIK INFORMATIKA</p>
        <p>SEMESTER {{ strtoupper($semester) }} – TAHUN AKADEMIK {{ $tahun_akademik }}</p>
    </div>

    @php
        // Pecah ruangan per 5 kolom agar tidak terlalu padat
        $ruanganChunks = $ruanganOptions->chunk(5);
        $chunkCount   = $ruanganChunks->count();
    @endphp

    @foreach($hariOptions as $hari)
        @foreach($ruanganChunks as $idx => $chunk)
            <h3 style="margin-bottom:4px">
                {{ strtoupper($hari) }} – HALAMAN {{ $idx + 1 }} / {{ $chunkCount }}
            </h3>
            <table>
                <thead>
                    <tr>
                        <th style="width:6%;">#</th>
                        <th style="width:12%;">JAM</th>
                        @foreach($chunk as $ruang)
                            <th class="ruangan-header" style="width:{{ round(82 / $chunk->count(), 2) }}%;">
                                {{ $ruang->nama_ruangan }}
                            </th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                @foreach($jamPerkuliahan as $jam)
                    @if($jam->jam_ke > 0)
                    <tr>
                        <td>{{ $jam->jam_ke }}</td>
                        <td>{{ $jam->jam_mulai }} – {{ $jam->jam_selesai }}</td>

                        @foreach($chunk as $ruang)
                            <td>
                                @php
                                    // Cari entry yang cocok hari/jam/ruangan
                                    $cell = collect($entries)
                                        ->first(function($e) use($hari, $jam, $ruang) {
                                            return $e['hari'] === $hari
                                                && $e['jam_mulai'] === $jam->jam_mulai
                                                && $e['jam_selesai'] === $jam->jam_selesai
                                                && $e['id_ruangan'] == $ruang->id_ruangan;
                                        });
                                @endphp

                                @if($cell)
                                    @php
                                        $isPraktik = data_get($cell, 'praktikum', false);
                                        $cls = $isPraktik ? 'matkul-info matkul-praktikum' : 'matkul-info';
                                    @endphp
                                    <div class="{{ $cls }}">
                                        <strong>{{ $cell['matakuliah'] }}</strong><br>
                                        Dosen: {{ $cell['dosen'] }}<br>
                                        Kelas: {{ $cell['kelas'] }}<br>
                                        SKS: {{ $cell['sks'] }}
                                    </div>
                                @else
                                    &nbsp;
                                @endif
                            </td>
                        @endforeach

                    </tr>
                    @endif
                @endforeach
                </tbody>
            </table>
        @endforeach
    @endforeach

    <div class="footer">
        Dicetak pada: {{ now()->format('d/m/Y H:i') }}
    </div>
</body>
</html>
