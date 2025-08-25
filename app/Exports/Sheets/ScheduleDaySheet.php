<?php
namespace App\Exports\Sheets;

use App\Models\ScheduleHeader;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\{
    FromArray, WithTitle, ShouldAutoSize, WithEvents, WithStyles
};
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ScheduleDaySheet implements FromArray, WithTitle, ShouldAutoSize, WithEvents, WithStyles
{
    protected int $headerId;
    protected string $hari;
    protected Collection $ruangan;
    protected int $pageIdx, $pageTotal;
    protected string $title;

    public function __construct(
        int $headerId,
        string $hari,
        Collection $ruangan,
        int $pageIdx,
        int $pageTotal,
        string $title
    ) {
        $this->headerId  = $headerId;
        $this->hari      = $hari;
        $this->ruangan   = $ruangan;
        $this->pageIdx   = $pageIdx;
        $this->pageTotal = $pageTotal;
        $this->title     = $title;
    }

    public function title(): string
    {
        return $this->title;
    }

    public function array(): array
    {
        $slots  = \App\Models\Timeslot::orderBy('jam_ke')->get();
        $header = ScheduleHeader::with('details.kombinasiDetail.matakuliah',
                                       'details.kombinasiDetail.dosen',
                                       'details.ruangan',
                                       'details.timeslot')
                                ->findOrFail($this->headerId);

        $matrix = [];
        foreach ($header->details as $d) {
            if ($d->hari === $this->hari) {
                $matrix[$d->timeslot->jam_ke][$d->ruangan->nama_ruangan] = $d;
            }
        }

        $rows[] = ["JADWAL - {$this->hari}"];
        $rows[] = [];

        $head = ['JAM', 'WAKTU'];
        foreach ($this->ruangan as $namaRuangan) {
            $head[] = $namaRuangan;
        }
        $rows[] = $head;

        foreach ($slots as $slot) {
            $row = [
                $slot->jam_ke,
                substr($slot->mulai, 0, 5) . '–' . substr($slot->selesai, 0, 5),
            ];

            foreach ($this->ruangan as $namaRuangan) {
                $d = $matrix[$slot->jam_ke][$namaRuangan] ?? null;
                if ($d) {
                    $mk  = $d->kombinasiDetail->matakuliah;
                    $dsn = $d->kombinasiDetail->dosen;

                    $cell = "{$mk->nama_matakuliah}\n"
                          . "{$dsn->nama_dosen}" . ($dsn->gelar_belakang ? ", {$dsn->gelar_belakang}" : '') . "\n"
                          . "Kelas: {$mk->semester_tempuh}{$d->kombinasiDetail->kelas}\n"
                          . "SKS: {$mk->sks}";

                    $row[] = $cell;
                } else {
                    $row[] = '';
                }
            }

            $rows[] = $row;
        }

        return $rows;
    }

    public function styles(Worksheet $sheet)
    {
        $sheet->getParent()->getDefaultStyle()->getFont()->setName('Arial')->setSize(11);
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $e) {
                $sheet = $e->sheet->getDelegate();
                $lastCol = chr(65 + 1 + $this->ruangan->count());

                $sheet->getDefaultRowDimension()->setRowHeight(60);
                $sheet->getRowDimension(2)->setRowHeight(-1);

                $sheet->mergeCells("A1:{$lastCol}1");
                $sheet->getStyle('A1')->applyFromArray([
                    'font' => ['bold' => true, 'size' => 11],
                    'alignment' => [
                        'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                        'vertical'   => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                    ],
                ]);

                $sheet->getStyle("A3:{$lastCol}3")->applyFromArray([
                    'font' => ['bold' => false],
                    'alignment' => [
                        'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                        'vertical'   => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                        'wrapText' => true,
                    ],
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                        ],
                    ],
                ]);

                $highestRow = $sheet->getHighestRow();
                $sheet->getStyle("A4:{$lastCol}{$highestRow}")->applyFromArray([
                    'alignment' => [
                        'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                        'vertical'   => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                        'wrapText' => true,
                    ],
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                        ],
                    ],
                ]);

                $sheet->getColumnDimension('A')->setWidth(6);
                $sheet->getColumnDimension('B')->setWidth(12);
                for ($i = 0; $i < $this->ruangan->count(); $i++) {
                    $col = chr(67 + $i); // C, D, E...
                    $sheet->getColumnDimension($col)->setWidth(30);
                }

                $sheet->getPageSetup()->setFitToWidth(1);
                $sheet->getPageSetup()->setFitToHeight(0);
                $sheet->getPageSetup()->setOrientation(
                    \PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_LANDSCAPE
                );
                $sheet->getPageMargins()
                      ->setTop(0.5)
                      ->setRight(0.5)
                      ->setLeft(0.5)
                      ->setBottom(0.5);
            },
        ];
    }
}
