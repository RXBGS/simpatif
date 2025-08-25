<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TimeslotSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            // kode , jam ,  mulai ,  selesai , break?
            ['JP1' ,  1 , '07:30','08:20',false],
            ['JP2' ,  2 , '08:20','09:10',false],
            ['JP3' ,  3 , '09:10','10:00',false],
            ['JP4' ,  4 , '10:00','10:50',false],
            ['JP5' ,  5 , '10:50','11:40',false],
            ['JP6' ,  6 , '11:40','12:30',true ],   // istirahat blok 1
            ['JP7' ,  7 , '13:00','13:50',false],
            ['JP8' ,  8 , '13:50','14:40',false],
            ['JP9' ,  9 , '14:40','15:30',true ],   // istirahat blok 2
            ['JP10', 10 , '16:00','16:50',false],   // slot wajib kelas A
            ['JP11', 11 , '16:50','17:40',true ],   // istirahat blok 3
            ['JP12', 12 , '18:10','19:00',false],
            ['JP13', 13 , '19:00','19:50',false],
            ['JP14', 14 , '19:50','20:40',false],
            ['JP15', 15 , '20:40','21:30',false],
        ];

        foreach ($rows as [$kode,$jam,$mulai,$selesai,$break]) {
            DB::table('timeslots')->insert([
                'kode'      => $kode,
                'jam_ke'    => $jam,
                'mulai'     => $mulai,
                'selesai'   => $selesai,
                'is_break'  => $break,
            ]);
        }
    }
}
