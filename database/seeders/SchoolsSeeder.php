<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SchoolsSeeder extends Seeder
{
    public function run(): void
    {
        $schools = [];

        // Нумерованные школы как в вашем списке:
        // №1, Гим 2, №3 ... №72, затем №74 ... №84
        foreach (range(1, 84) as $n) {
            if ($n === 73) {
                continue; // №73 в списке нет
            }

            if ($n === 2) {
                $schools[] = 'Гим 2';
            } else {
                $schools[] = '№ ' . $n;
            }
        }

        // Отдельные школы из списка
        $schools = array_merge($schools, [
            'МТДМХ',
            'Гим 1',
            'Дурахшан',
            'Мак инт',
            'Нур',
            'Сафина',
            'Амид',
            'Литсей',
        ]);

        foreach ($schools as $school) {
            $exists = DB::table('schools')
                ->where('name', $school)
                ->exists();

            if (!$exists) {
                DB::table('schools')->insert([
                    'name'       => $school,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}