<?php

namespace App\Http\Controllers;

use App\Models\{
    RuanganModel,
    Timeslot,
    ScheduleHeader,
    ScheduleDetail,
    KombinasiDetail,
    KombinasiJadwal
};
use App\Services\SchedulerService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Exports\ScheduleMultiSheetExport;
use Maatwebsite\Excel\Facades\Excel;

class ScheduleController extends Controller
{
    public function create()
    {
        $ruangan = RuanganModel::all();

        $tahunAjaranOptions = KombinasiJadwal::query()
            ->select('tahun_akademik')
            ->distinct()
            ->orderBy('tahun_akademik', 'desc')
            ->pluck('tahun_akademik');

        return view('schedule.form', compact('ruangan', 'tahunAjaranOptions'));
    }

    public function store(Request $request, SchedulerService $svc)
    {
        $data = $request->validate([
            'tahun_akademik' => 'required',
            'semester'       => 'required|in:genap,gasal',
            'availabilities' => 'required|array', // <- validasi input hari-ruangan
        ]);

        $cds = KombinasiDetail::with(['dosen', 'matakuliah'])
            ->whereHas('jadwalHeader', fn($q) => $q->where([
                'tahun_akademik' => $data['tahun_akademik'],
                'semester'       => $data['semester'],
            ]))
            ->get();

        if ($cds->isEmpty()) {
            return back()->with('error', 'Data kombinasi kosong.');
        }

        $assign = $svc->generate(
            $cds,
            RuanganModel::all(),
            Timeslot::active()->get(),
            $request->input('availabilities')  // ⬅️ ini penting
        );

        try {
            DB::transaction(function () use ($assign, $data) {
                $header = ScheduleHeader::create($data + ['generated_at' => now()]);
                foreach ($assign as $cdId => [$hari, $ruangan_id, $block]) {
                    foreach ($block as $slot) {
                        ScheduleDetail::create([
                            'schedule_header_id'  => $header->id,
                            'kombinasi_detail_id' => $cdId,
                            'ruangan_id'          => $ruangan_id,
                            'timeslot_id'         => $slot->id,
                            'hari'                => $hari,
                        ]);
                    }
                }
            });
        } catch (\Exception $e) {
            logger()->error('Gagal buat jadwal: ' . $e->getMessage());
            return back()->with('error', 'Gagal membuat jadwal: ' . $e->getMessage());
        }

        return redirect()
            ->route('schedule.show', ScheduleHeader::latest()->first())
            ->with('success', 'Jadwal berhasil dibuat!');
    }


    public function show(ScheduleHeader $schedule)
    {
        $details = $schedule->details()
            ->with(['kombinasiDetail.matakuliah', 'kombinasiDetail.dosen', 'ruangan', 'timeslot'])
            ->get()
            ->groupBy('hari');

        return view('schedule.show', [
            'scheduleHeader' => $schedule,
            'details'        => $details,
        ]);
    }

    public function index()
    {
        $headers = ScheduleHeader::latest()->paginate(10);
        return view('schedule.index', compact('headers'));
    }

    public function destroy(ScheduleHeader $schedule)
    {
        DB::transaction(function () use ($schedule) {
            $schedule->details()->delete();
            $schedule->delete();
        });

        return redirect()
            ->route('schedule.index')
            ->with('success', 'Jadwal berhasil dihapus.');
    }

    public function pdf(ScheduleHeader $schedule)
    {
        $details = $schedule->details()
            ->with(['kombinasiDetail.matakuliah', 'kombinasiDetail.dosen', 'ruangan', 'timeslot'])
            ->get();

        $matrixDetail = [];
        $ruanganTerpakai = [];

        foreach ($details as $d) {
            $hari = $d->hari;
            $namaRuangan = $d->ruangan->nama_ruangan;
            $jamKe = $d->timeslot->jam_ke;

            $matrixDetail[$hari][$namaRuangan][$jamKe] = $d;
            $ruanganTerpakai[$hari][$namaRuangan] = true;
        }

        foreach ($ruanganTerpakai as $hari => $ruangSet) {
            $ruanganTerpakai[$hari] = collect(array_keys($ruangSet))->sort()->values();
        }

        $hariList = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];
        $slots    = Timeslot::orderBy('jam_ke')->get();

        return \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.schedule', [
            'schedule'        => $schedule,
            'hariList'        => $hariList,
            'slots'           => $slots,
            'matrixDetail'    => $matrixDetail,
            'ruanganTerpakai' => $ruanganTerpakai,
        ])->setPaper('a4', 'landscape')->download("jadwal-{$schedule->id}.pdf");
    }



    public function exportExcel(int $id)
    {
        return Excel::download(new ScheduleMultiSheetExport($id), "jadwal-{$id}.xlsx");
    }

    public function downloadUser()
    {
        $headers = ScheduleHeader::orderBy('generated_at','desc')
                                ->paginate(10);

        return view('landingpage.unduh', compact('headers'));
    }

}
