<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Furniture',
                'slug' => 'furniture',
                'description' => 'Meja, kursi, lemari, dan perabotan lainnya',
                'icon' => 'chair',
                'color' => '#8B5CF6',
            ],
            [
                'name' => 'Electronics',
                'slug' => 'electronics',
                'description' => 'Komputer, printer, proyektor, dan peralatan elektronik',
                'icon' => 'computer-desktop',
                'color' => '#3B82F6',
            ],
            [
                'name' => 'Infrastructure',
                'slug' => 'infrastructure',
                'description' => 'Tangga, pagar, pintu, jendela, dan infrastruktur bangunan',
                'icon' => 'building-office',
                'color' => '#6B7280',
            ],
            [
                'name' => 'Laboratory',
                'slug' => 'laboratory',
                'description' => 'Alat lab, mikroskop, dan peralatan laboratorium',
                'icon' => 'beaker',
                'color' => '#10B981',
            ],
            [
                'name' => 'Sports',
                'slug' => 'sports',
                'description' => 'Bola, net, matras, dan peralatan olahraga',
                'icon' => 'trophy',
                'color' => '#F59E0B',
            ],
            [
                'name' => 'Library',
                'slug' => 'library',
                'description' => 'Rak buku, meja baca, dan peralatan perpustakaan',
                'icon' => 'book-open',
                'color' => '#EC4899',
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
