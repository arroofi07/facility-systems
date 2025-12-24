<?php

namespace Database\Seeders;

use App\Models\Location;
use Illuminate\Database\Seeder;

class LocationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Gedung Utama
        $gedungUtama = Location::create([
            'name' => 'Gedung Utama',
            'code' => 'GU',
            'type' => 'building',
            'description' => 'Gedung utama sekolah',
        ]);

        // Lantai 1 Gedung Utama
        $lantai1 = Location::create([
            'name' => 'Lantai 1',
            'code' => 'GU-L1',
            'type' => 'floor',
            'parent_id' => $gedungUtama->id,
        ]);

        // Ruangan di Lantai 1
        $rooms1 = [
            ['name' => 'Ruang Kelas 1A', 'code' => 'GU-L1-R1A', 'type' => 'room'],
            ['name' => 'Ruang Kelas 1B', 'code' => 'GU-L1-R1B', 'type' => 'room'],
            ['name' => 'Ruang Guru', 'code' => 'GU-L1-RG', 'type' => 'room'],
            ['name' => 'Ruang Kepala Sekolah', 'code' => 'GU-L1-RKS', 'type' => 'room'],
        ];

        foreach ($rooms1 as $room) {
            Location::create(array_merge($room, ['parent_id' => $lantai1->id]));
        }

        // Lantai 2 Gedung Utama
        $lantai2 = Location::create([
            'name' => 'Lantai 2',
            'code' => 'GU-L2',
            'type' => 'floor',
            'parent_id' => $gedungUtama->id,
        ]);

        // Ruangan di Lantai 2
        $rooms2 = [
            ['name' => 'Ruang Kelas 2A', 'code' => 'GU-L2-R2A', 'type' => 'room'],
            ['name' => 'Ruang Kelas 2B', 'code' => 'GU-L2-R2B', 'type' => 'room'],
            ['name' => 'Lab Komputer', 'code' => 'GU-L2-LK', 'type' => 'room'],
            ['name' => 'Perpustakaan', 'code' => 'GU-L2-PRP', 'type' => 'room'],
        ];

        foreach ($rooms2 as $room) {
            Location::create(array_merge($room, ['parent_id' => $lantai2->id]));
        }

        // Gedung Olahraga
        $gedungOlahraga = Location::create([
            'name' => 'Gedung Olahraga',
            'code' => 'GO',
            'type' => 'building',
            'description' => 'Gedung olahraga dan lapangan',
        ]);

        Location::create([
            'name' => 'Lapangan Basket',
            'code' => 'GO-LB',
            'type' => 'area',
            'parent_id' => $gedungOlahraga->id,
        ]);

        Location::create([
            'name' => 'Gudang Olahraga',
            'code' => 'GO-GD',
            'type' => 'room',
            'parent_id' => $gedungOlahraga->id,
        ]);
    }
}
