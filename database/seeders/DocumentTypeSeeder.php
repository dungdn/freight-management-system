<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DocumentTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $types = [
            [
                'code' => 'HBL',
                'name' => 'House Bill of Lading (Ocean)',
                'category' => 'OCEAN',
                'numbering_sequence_type' => 'HBL',
                'is_transport_document' => true,
                'sort_order' => 1,
            ],
            [
                'code' => 'MBL',
                'name' => 'Master Bill of Lading (Carrier)',
                'category' => 'OCEAN',
                'numbering_sequence_type' => 'MBL',
                'is_transport_document' => true,
                'sort_order' => 2,
            ],
            [
                'code' => 'HAWB',
                'name' => 'House Air Waybill (Air)',
                'category' => 'AIR',
                'numbering_sequence_type' => 'HBL',
                'is_transport_document' => true,
                'sort_order' => 3,
            ],
            [
                'code' => 'MAWB',
                'name' => 'Master Air Waybill (Airline)',
                'category' => 'AIR',
                'numbering_sequence_type' => 'MBL',
                'is_transport_document' => true,
                'sort_order' => 4,
            ],
            [
                'code' => 'SI',
                'name' => 'Shipping Instructions',
                'category' => 'COMMON',
                'numbering_sequence_type' => null,
                'is_transport_document' => false,
                'sort_order' => 5,
            ],
            [
                'code' => 'AN',
                'name' => 'Arrival Notice',
                'category' => 'COMMON',
                'numbering_sequence_type' => null,
                'is_transport_document' => false,
                'sort_order' => 6,
            ],
            [
                'code' => 'DO',
                'name' => 'Delivery Order',
                'category' => 'COMMON',
                'numbering_sequence_type' => 'DO',
                'is_transport_document' => false,
                'sort_order' => 7,
            ],
        ];

        foreach ($types as $type) {
            DB::table('document_types')->updateOrInsert(
                ['code' => $type['code']],
                array_merge($type, [
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ])
            );
        }
    }
}
