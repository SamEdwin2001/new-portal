<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\ModuleDepartmentAccess;

class ModuleDepartmentAccessSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $modules = [
            'VatRegistration',
            'GoAmlRegistration',
            'CustomRegistration',
            'CorporateTaxRegistration',
            'BusinessSetupNewToCountry',
            'BusinessSetupUaeResident',
            'CompanyBankAccountFreezone',
            'CompanyBankAccountMainland',
            'CorporateTaxReturnFiling',
            'TradeLicenseRenewal',
            'VatReturnFiling',
            'VisaApplication',
        ];
    
        $departmentId = 1; // Example: Business Registration
    
        foreach ($modules as $module) {
            ModuleDepartmentAccess::create([
                'module_name' => $module,
                'department_id' => $departmentId,
            ]);
        }
    }
}
