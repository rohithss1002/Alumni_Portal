<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Institution;

class InstitutionSeeder extends Seeder
{
    public function run()
    {
        Institution::updateOrCreate(
            ['subdomain' => 'alumni'], // subdomain used to resolve tenant locally
            [
                'name'     => 'Test College',
                'logo_path'=> null,
                'branding' => json_encode([
                    'primary' => '#0d6efd',
                    'accent'  => '#6610f2',
                    'welcome' => 'Welcome to Test College Alumni Portal'
                ]),
            ]
        );
    }
}
