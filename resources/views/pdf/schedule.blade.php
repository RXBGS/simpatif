<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>JADWAL PERKULIAHAN SEMESTER {{ strtoupper($schedule->semester) }} – TA {{ $schedule->tahun_akademik }}</title>
  <style>
    body { font-family: sans-serif; font-size:12px; margin:0; padding:0; }
    h1 { text-align:center; font-size:16px; margin-bottom:12px; }
    .day-title { font-weight:bold; font-size:14px; margin:16px 0 4px; }
    table { width:100%; border-collapse:collapse; margin-bottom:12px; }
    th, td { border:1px solid #333; vertical-align:top; padding:4px; }
    th { background:#eee; text-align:center; }
    .col-jam { width:4%; }
    .col-wkt { width:14%; white-space:nowrap; }
    .cell {
      text-align:center;
      font-size:12px;
      line-height:1em;
      white-space: normal;
      padding:4px;
    }
    .page-break { page-break-after: always; }
  </style>
</head>
<body>

  <h1>
    JADWAL PERKULIAHAN<br>
    SEMESTER {{ strtoupper($schedule->semester) }} – TA {{ $schedule->tahun_akademik }}
  </h1>

  @foreach($hariList as $hari)
    @php
      $ruangHariIni = $ruanganTerpakai[$hari] ?? collect();
    @endphp

    <div class="day-title">
      {{ strtoupper($hari) }}
    </div>

    <table>
      <thead>
        <tr>
          <th class="col-jam">JAM</th>
          <th class="col-wkt">WAKTU</th>
          @foreach($ruangHariIni as $namaRuangan)
            <th>{{ $namaRuangan }}</th>
          @endforeach
        </tr>
      </thead>
      <tbody>
        @foreach($slots as $slot)
          <tr>
            <td>{{ $slot->jam_ke }}</td>
            <td>{{ substr($slot->mulai,0,5) }} - {{ substr($slot->selesai,0,5) }}</td>
            @foreach($ruangHariIni as $namaRuangan)
              @php
                $detail = $matrixDetail[$hari][$namaRuangan][$slot->jam_ke] ?? null;
              @endphp
              <td class="cell">
                @if($detail)
                  @php
                    $mk  = $detail->kombinasiDetail->matakuliah;
                    $dsn = $detail->kombinasiDetail->dosen;
                  @endphp
                  <strong>{{ $mk->nama_matakuliah }}</strong><br>
                  {{ $dsn->nama_dosen }}{{ $dsn->gelar_belakang ? ', '.$dsn->gelar_belakang : '' }}<br>
                  Kelas: {{ $mk->semester_tempuh }}{{ $detail->kombinasiDetail->kelas }}<br>
                  SKS: {{ $mk->sks }}
                @endif
              </td>
            @endforeach
          </tr>

          @if(in_array($slot->jam_ke, [6,9,11]))
            <tr>
              <td colspan="{{ 2 + $ruangHariIni->count() }}" style="padding:0;">
                <div style="border-top:1px dashed #333; margin:4px 0;"></div>
              </td>
            </tr>
          @endif
        @endforeach
      </tbody>
    </table>

    @if($hari !== end($hariList))
      <div class="page-break"></div>
    @endif
  @endforeach

  <div style="text-align:right; font-size:11px;">
    Dicetak pada: {{ now()->format('d/m/Y H:i') }}
  </div>
</body>
</html>
