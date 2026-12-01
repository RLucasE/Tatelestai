<?php

namespace Database\Seeders;

use App\Models\EstablishmentType;
use Illuminate\Database\Seeder;

class EstablishmentTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $types = [
            [
                'name' => 'Restaurante',
                'slug' => 'restaurante',
                'description' => 'Un lugar donde se sirven comidas y bebidas.',
            ],
            [
                'name' => 'Cafetería',
                'slug' => 'cafetería',
                'description' => 'Un establecimiento que sirve café y otros alimentos ligeros.',
            ],
            [
                'name' => 'Supermercado',
                'slug' => 'supermercado',
                'description' => 'Un gran establecimiento que vende alimentos y otros productos.',
            ],
        ];

        foreach ($types as $type) {
            $establishmentType = EstablishmentType::withTrashed()->firstOrCreate(
                ['name' => $type['name']],
                [
                    'slug' => $type['slug'],
                    'description' => $type['description'],
                ]
            );

            if ($establishmentType->trashed()) {
                $establishmentType->restore();
            }
        }
    }
}
