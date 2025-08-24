<?php
// database/seeders/SupplierSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Supplier;

class SupplierSeeder extends Seeder
{
    public function run()
    {
        $suppliers = [
            [
                'name' => 'PT. Electronics Indonesia',
                'email' => 'sales@electronics.co.id',
                'phone' => '+62-21-1234567',
                'address' => 'Jl. Sudirman No. 123, Jakarta Pusat',
                'contact_person' => 'Budi Santoso',
            ],
            [
                'name' => 'CV. Fashion Trends',
                'email' => 'info@fashiontrends.com',
                'phone' => '+62-22-2345678',
                'address' => 'Jl. Braga No. 45, Bandung',
                'contact_person' => 'Sari Dewi',
            ],
            [
                'name' => 'UD. Makanan Sehat',
                'email' => 'order@makansehat.com',
                'phone' => '+62-31-3456789',
                'address' => 'Jl. Pahlawan No. 67, Surabaya',
                'contact_person' => 'Ahmad Rizki',
            ],
            [
                'name' => 'Toko Rumah Indah',
                'email' => 'contact@rumahindah.net',
                'phone' => '+62-274-4567890',
                'address' => 'Jl. Malioboro No. 89, Yogyakarta',
                'contact_person' => 'Maya Sari',
            ],
            [
                'name' => 'CV. Office Plus',
                'email' => 'sales@officeplus.co.id',
                'phone' => '+62-21-5678901',
                'address' => 'Jl. Thamrin No. 234, Jakarta',
                'contact_person' => 'Rudi Hermawan',
            ],
        ];

        foreach ($suppliers as $supplier) {
            Supplier::create($supplier);
        }
    }
}
