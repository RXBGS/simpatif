<?php

namespace App\Services;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;

class SchedulerService
{
    public function generate(Collection $cds, Collection $rooms, Collection $slots, array $allowedPerDay): array
    {
        $assign     = [];
        $slots      = $slots->sortBy('jam_ke')->values();

        $busyDosen = [];
        $busyRoom  = [];

        // 1. Pisahkan kelas A dan reguler
        $kelasA = $cds
            ->filter(fn($cd) => $cd->kelas === 'A')
            ->sortByDesc(fn($cd) => (int)($cd->matakuliah->sks ?? 1))
            ->shuffle();

        $reguler = $cds->reject(fn($cd) => $cd->kelas === 'A');

        foreach ([$kelasA, $reguler] as $group) {
            foreach ($group as $cd) {
                $kelas   = $cd->kelas;
                $sks     = (int)($cd->matakuliah->sks ?? 1);
                $isPrak  = strtolower($cd->matakuliah->praktikum) === 'iya';

                // Preferensi kelas A vs reguler
                if ($kelas === 'A') {
                    $preferredJP   = range(10, 15);
                    $fallbackJP    = range(9, 15);
                    $preferredDays = ['Rabu', 'Kamis', 'Jumat', 'Senin', 'Selasa'];
                } else {
                    $preferredJP   = range(1, 9);
                    $fallbackJP    = range(1, 11); // fallback untuk reguler
                    $preferredDays = array_keys($allowedPerDay); // default urutan
                }

                $roomCands = $isPrak
                    ? $rooms->filter(fn($r) => (int)$r->is_lab === 1)
                    : $rooms;

                // 1. Try preferred
                $found = $this->tryAssign($cd, $slots, $roomCands, $allowedPerDay,
                    $busyDosen, $busyRoom, $preferredJP, $sks, $preferredDays);

                // 2. Fallback kelas A
                if (!$found && $kelas === 'A') {
                    Log::warning("⚠️ TERPAKSA fallback kelas A ke JP8–15 untuk cd_id={$cd->id}");
                    $found = $this->tryAssign($cd, $slots, $roomCands, $allowedPerDay,
                        $busyDosen, $busyRoom, $fallbackJP, $sks, $preferredDays);
                }

                // 3. Fallback kelas reguler (JP1–15)
                if (!$found && $kelas !== 'A') {
                    Log::warning("⚠️ Fallback reguler ke JP1–15 untuk cd_id={$cd->id}, kelas={$kelas}");
                    $found = $this->tryAssign($cd, $slots, $roomCands, $allowedPerDay,
                        $busyDosen, $busyRoom, $fallbackJP, $sks, array_keys($allowedPerDay));
                }

                if (!$found) {
                    throw new \RuntimeException("Tidak ditemukan slot valid untuk cd_id={$cd->id}, SKS={$sks}, kelas={$kelas}.");
                }

                [$hari, $ruangId, $blk] = $found;

                foreach ($blk as $sl) {
                    $busyDosen[$cd->id_dosen][$hari][$sl->id] = true;
                    $busyRoom[$ruangId][$hari][$sl->id] = true;
                }

                $assign[$cd->id] = $found;
            }
        }

        return $assign;
    }


    private function countAvailableSlotsInRange($day, array $range, $busyRoom, $slots): int
    {
        $count = 0;
        foreach ($slots as $slot) {
            if (!in_array($slot->jam_ke, $range)) continue;
            $slotId = $slot->id;
            $used = 0;
            foreach ($busyRoom as $room => $days) {
                if (!empty($days[$day][$slotId])) $used++;
            }
            if ($used < 4) $count++; // threshold: slot dianggap masih longgar
        }
        return $count;
    }



    private function tryAssign($cd, $slots, $roomCands, $allowedPerDay, &$busyDosen, &$busyRoom, $jpRange, $sks, $prioritizedDays = [])
    {
        $dosenId = $cd->id_dosen;
        $jamIstirahat = [6];
        $kelas = $cd->kelas;

        $dayLoop = !empty($prioritizedDays) ? $prioritizedDays : array_keys($allowedPerDay);

        // Reprioritasi hari berdasarkan ketersediaan JP10–15
        if ($kelas === 'A') {
            usort($dayLoop, function($a, $b) use ($busyRoom, $slots) {
                $aCount = $this->countAvailableSlotsInRange($a, range(10, 15), $busyRoom, $slots);
                $bCount = $this->countAvailableSlotsInRange($b, range(10, 15), $busyRoom, $slots);
                return $bCount <=> $aCount; // urutkan dari hari yang lebih longgar
            });
        }

        foreach ($dayLoop as $day) {
            if (!isset($allowedPerDay[$day])) continue;

            $ruanganIds = $allowedPerDay[$day];
            $filteredRooms = $roomCands->whereIn('id_ruangan', $ruanganIds)->shuffle();
            $total = $slots->count();

            foreach ($filteredRooms as $room) {
                $rid = $room->id_ruangan;

                for ($i = 0; $i <= $total - $sks; $i++) {
                    $block = array_values($slots->slice($i, $sks)->all());

                    // a) Cek urutan JP (boleh gap 1 jika istirahat)
                    $ok = true;
                    for ($j = 1; $j < $sks; $j++) {
                        $gap = $block[$j]->jam_ke - $block[$j - 1]->jam_ke;
                        if ($gap === 1) continue;
                        if ($gap === 2) {
                            $jpTengah = $block[$j - 1]->jam_ke + 1;
                            if (in_array($jpTengah, $jamIstirahat)) continue;
                        }
                        $ok = false;
                        break;
                    }
                    if (!$ok) continue;

                    // b) Cek semua JP dalam range
                    $blockJP = array_map(fn($sl) => $sl->jam_ke, $block);
                    if (!collect($blockJP)->every(fn($jp) => in_array($jp, $jpRange))) continue;

                    // c) Cek konflik dosen dan ruangan
                    foreach ($block as $sl) {
                        if (!empty($busyDosen[$dosenId][$day][$sl->id]) ||
                            !empty($busyRoom[$rid][$day][$sl->id])) {
                            $ok = false;
                            break;
                        }
                    }
                    if (!$ok) continue;

                    return [$day, $rid, $block];
                }
            }
        }

        return null;
    }


}
