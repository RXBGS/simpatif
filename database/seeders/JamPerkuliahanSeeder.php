<?php

namespace Database\Seeders;

use App\Models\JamPerkuliahanModel;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class JamPerkuliahanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $data = [
            ['kode' => 'JP1', 'jam_ke' => 1, 'waktu' => '07.30-08.20'],
            ['kode' => 'JP2', 'jam_ke' => 2, 'waktu' => '08.20-09.10'],
            ['kode' => 'JP3', 'jam_ke' => 3, 'waktu' => '09.10-10.00'],
            ['kode' => 'JP4', 'jam_ke' => 4, 'waktu' => '10.00-10.50'],
            ['kode' => 'JP5', 'jam_ke' => 5, 'waktu' => '10.50-11.40'],
            ['kode' => 'JP6', 'jam_ke' => 6, 'waktu' => '11.40-12.30'],
            ['kode' => 'IST', 'jam_ke' => 0, 'waktu' => '12.30-13.00'],
            ['kode' => 'JP7', 'jam_ke' => 7, 'waktu' => '13.00-13.50'],
            ['kode' => 'JP8', 'jam_ke' => 8, 'waktu' => '13.50-14.40'],
            ['kode' => 'JP9', 'jam_ke' => 9, 'waktu' => '14.40-15.30'],
            ['kode' => 'IST', 'jam_ke' => 0, 'waktu' => '15.30-16.00'],
            ['kode' => 'JP10', 'jam_ke' => 10, 'waktu' => '16.00-16.50'],
            ['kode' => 'JP11', 'jam_ke' => 11, 'waktu' => '16.50-17.40'],
            ['kode' => 'IST', 'jam_ke' => 0, 'waktu' => '17.40-18.10'],
            ['kode' => 'JP12', 'jam_ke' => 12, 'waktu' => '18.10-19.00'],
            ['kode' => 'JP13', 'jam_ke' => 13, 'waktu' => '19.00-19.50'],
            ['kode' => 'JP14', 'jam_ke' => 14, 'waktu' => '19.50-20.40'],
            ['kode' => 'JP15', 'jam_ke' => 15, 'waktu' => '20.40-21.30'],
        ];

        foreach ($data as $jam) {
            JamPerkuliahanModel::create($jam);
        }

        $this->command->info('Data jam perkuliahan berhasil ditambahkan!');
    }
}
