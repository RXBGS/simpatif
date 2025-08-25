<?php
namespace App\Exports;

use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use App\Models\ScheduleHeader;

class ScheduleMultiSheetExport implements WithMultipleSheets
{
    protected int $headerId;

    public function __construct(int $headerId)
    {
        $this->headerId = $headerId;
    }

    public function sheets(): array
    {
        $schedule = ScheduleHeader::with('details.ruangan')->findOrFail($this->headerId);
        $hariList = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];

        $usedRoomsPerDay = [];

        foreach ($schedule->details as $d) {
            $usedRoomsPerDay[$d->hari][$d->ruangan->nama_ruangan] = true;
        }

        $sheets = [];

        foreach ($hariList as $hari) {
            $ruangHariIni = collect(array_keys($usedRoomsPerDay[$hari] ?? []))->sort()->values();
            $sheets[] = new \App\Exports\Sheets\ScheduleDaySheet(
                $this->headerId,
                $hari,
                $ruangHariIni,
                1,
                1,
                $hari
            );
        }

        return $sheets;
    }
}
