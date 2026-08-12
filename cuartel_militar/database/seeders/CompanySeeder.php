<?php

namespace Database\Seeders;

use App\Models\Company;
use Illuminate\Database\Seeder;

class CompanySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $companies = [
            ['actividad' => 'Compañía de asalto'],
            ['actividad' => 'Compañía de apoyo'],
            ['actividad' => 'Compañía de comunicaciones'],
            ['actividad' => 'Compañía de transporte'],
        ];

        foreach ($companies as $company) {
            Company::create($company);
        }
    }
}
