<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AirFreightMasterSeeder extends Seeder
{
    public function run(): void
    {
        $companyId = DB::table('companies')->where('code', 'CARGO_VN')->value('id') ?? 1;

        // 1. Airports
        $krId = DB::table('countries')->where('iso2', 'KR')->value('id');
        $jpId = DB::table('countries')->where('iso2', 'JP')->value('id');
        $deId = DB::table('countries')->where('iso2', 'DE')->value('id');
        $thId = DB::table('countries')->where('iso2', 'TH')->value('id');
        $gbId = DB::table('countries')->where('iso2', 'GB')->value('id');

        $airports = [
            ['iata_code' => 'ICN', 'icao_code' => 'RKSI', 'name' => 'Incheon International Airport', 'country_id' => $krId, 'timezone' => 'Asia/Seoul', 'is_active' => true],
            ['iata_code' => 'NRT', 'icao_code' => 'RJAA', 'name' => 'Narita International Airport', 'country_id' => $jpId, 'timezone' => 'Asia/Tokyo', 'is_active' => true],
            ['iata_code' => 'FRA', 'icao_code' => 'EDDF', 'name' => 'Frankfurt Airport', 'country_id' => $deId, 'timezone' => 'Europe/Berlin', 'is_active' => true],
            ['iata_code' => 'BKK', 'icao_code' => 'VTBS', 'name' => 'Suvarnabhumi Airport', 'country_id' => $thId, 'timezone' => 'Asia/Bangkok', 'is_active' => true],
            ['iata_code' => 'LHR', 'icao_code' => 'EGLL', 'name' => 'London Heathrow Airport', 'country_id' => $gbId, 'timezone' => 'Europe/London', 'is_active' => true],
        ];

        foreach ($airports as $ap) {
            if ($ap['country_id']) {
                DB::table('airports')->updateOrInsert(
                    ['iata_code' => $ap['iata_code']],
                    array_merge($ap, [
                        'created_at' => now(),
                        'updated_at' => now(),
                    ])
                );
            }
        }

        // 2. Airlines as Business Partners
        $airlines = [
            [
                'partner_code' => 'VN_AIR',
                'legal_name' => 'Vietnam Airlines JSC',
                'display_name' => 'Vietnam Airlines (738)',
                'partner_kind' => 'CORP',
                'tax_code' => '0100107518',
                'status' => 'ACTIVE',
            ],
            [
                'partner_code' => 'KE_AIR',
                'legal_name' => 'Korean Air Lines Co., Ltd.',
                'display_name' => 'Korean Air Cargo (180)',
                'partner_kind' => 'CORP',
                'tax_code' => '0301429988',
                'status' => 'ACTIVE',
            ],
            [
                'partner_code' => 'SQ_AIR',
                'legal_name' => 'Singapore Airlines Cargo Pte Ltd',
                'display_name' => 'Singapore Airlines Cargo (618)',
                'partner_kind' => 'CORP',
                'tax_code' => '0302345566',
                'status' => 'ACTIVE',
            ],
            [
                'partner_code' => 'CX_AIR',
                'legal_name' => 'Cathay Pacific Airways Limited',
                'display_name' => 'Cathay Pacific Cargo (160)',
                'partner_kind' => 'CORP',
                'tax_code' => '0301112233',
                'status' => 'ACTIVE',
            ],
            [
                'partner_code' => 'QR_AIR',
                'legal_name' => 'Qatar Airways Q.C.S.C',
                'display_name' => 'Qatar Airways Cargo (157)',
                'partner_kind' => 'CORP',
                'tax_code' => '0308889900',
                'status' => 'ACTIVE',
            ],
        ];

        foreach ($airlines as $al) {
            $partnerId = DB::table('business_partners')->where('company_id', $companyId)->where('partner_code', $al['partner_code'])->value('id');
            if (!$partnerId) {
                $partnerId = DB::table('business_partners')->insertGetId(array_merge($al, [
                    'company_id' => $companyId,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]));
            } else {
                DB::table('business_partners')->where('id', $partnerId)->update(array_merge($al, ['updated_at' => now()]));
            }

            // Roles
            foreach (['CARRIER', 'VENDOR'] as $role) {
                DB::table('partner_roles')->updateOrInsert(
                    [
                        'company_id' => $companyId,
                        'business_partner_id' => $partnerId,
                        'role_code' => $role,
                    ],
                    [
                        'is_active' => true,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]
                );
            }
        }
    }
}
