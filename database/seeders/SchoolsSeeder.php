<?php

namespace Database\Seeders;

use App\Models\School;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SchoolsSeeder extends Seeder
{
    public function run(): void
    {
        $schools = [];

        foreach (range(1, 84) as $n) {
            $schools[] = [
                'number' => (string) $n,
                'name' => '№ ' . $n,
            ];
        }

        $schools = array_merge($schools, [
            ['number' => 'Гимназия-1', 'name' => 'Гимназия 1'],
            ['number' => 'Гимназия-2', 'name' => 'Гимназия 2'],
            ['number' => 'Литсей-1', 'name' => 'Литсей 1'],
            ['number' => 'МХБ', 'name' => 'МХБ'],
            ['number' => 'Хист', 'name' => 'Хист'],
        ]);

        foreach ($schools as $i => $data) {
            $index = $i + 1;

            $school = School::updateOrCreate(
                ['number' => $data['number']],
                [
                    'name' => $data['name'],
                    'status' => 'active',
                ]
            );

            User::updateOrCreate(
                ['email' => "schools{$index}@gmail.com"],
                [
                    'name' => $data['name'],
                    'password' => Hash::make("schools-{$index}"),
                    'role' => 'librarian',
                    'study_language' => 'tajik',
                    'registration_status' => 'approved',
                    'approved_at' => now(),
                    'email_verified_at' => now(),
                    'school_id' => $school->id,
                ]
            );
        }
    }
}
