<?php

namespace Database\Seeders;

use App\Models\Staff;
use Illuminate\Database\Seeder;

class StaffSeeder extends Seeder
{
    public function run(): void
    {
        $staff = [
            ['name' => 'John Brown', 'position' => 'IT Administrator', 'phone' => '876-555-0101', 'email' => 'john.brown@example.com', 'photo' => 'john.jpg'],
            ['name' => 'Sarah Williams', 'position' => 'Lecturer', 'phone' => '876-555-0102', 'email' => 'sarah.williams@example.com', 'photo' => 'sarah.jpg'],
            ['name' => 'Michael Smith', 'position' => 'Database Administrator', 'phone' => '876-555-0103', 'email' => 'michael.smith@example.com', 'photo' => 'michael.jpg'],
            ['name' => 'Jessica Clarke', 'position' => 'Student Services Officer', 'phone' => '876-555-0104', 'email' => 'jessica.clarke@example.com', 'photo' => 'jessica.jpg'],
            ['name' => 'David Johnson', 'position' => 'Software Developer', 'phone' => '876-555-0105', 'email' => 'david.johnson@example.com', 'photo' => 'david.jpg'],
        ];

        // Email identifies each SQL staff row when the seeder is run again.
        foreach ($staff as $person) {
            Staff::updateOrCreate(['email' => $person['email']], $person);
        }
    }
}
