<?php

namespace Database\Seeders;

use App\Models\School;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SchoolsSeeder extends Seeder
{
    /**
     * Языки обучения школ — по сводным отчётам районного отдела.
     * Всё, что не перечислено ниже, считается таджикским.
     */
    private const RUSSIAN = [
        '10', '14', '15', '18', '19', '24', '26', '28', '33', '50', '58', '76',
        'Амид', 'Нур', 'Дурахшан', 'Сафина', 'Хист',
    ];

    /** № 57 назван и в русском, и в узбекском списке — оставлен здесь, как указано позже. */
    private const UZBEK = [
        '3', '6', '7', '43', '46', '48', '51', '52', '53', '56', '57', '59',
        '60', '63', '64', '65', '66', '67', '68', '69', '70', '72', '74', '75',
        '77', '78', '79', '81', '82',
    ];

    public function run(): void
    {
        $schools = [];

        foreach (range(1, 84) as $n) {
            $schools[] = ['number' => (string) $n, 'name' => '№ ' . $n];
        }

        foreach (['Гимназия-1' => 'Гимназия 1', 'Гимназия-2' => 'Гимназия 2', 'Литсей-1' => 'Литсей 1',
                  'МХБ' => 'МХБ', 'Хист' => 'Хист', 'Амид' => 'Амид', 'Нур' => 'Нур',
                  'Дурахшан' => 'Дурахшан', 'Сафина' => 'Сафина'] as $number => $name) {
            $schools[] = ['number' => $number, 'name' => $name];
        }

        foreach ($schools as $i => $data) {
            $index = $i + 1;
            $language = $this->languageOf($data['number']);

            $school = School::updateOrCreate(
                ['number' => $data['number']],
                [
                    'name' => $data['name'],
                    'language' => $language,
                    'status' => 'active',
                ]
            );

            // Библиотекарь работает с учебниками того же языка, что и его школа
            User::updateOrCreate(
                ['email' => "schools{$index}@gmail.com"],
                [
                    'name' => $data['name'],
                    'password' => Hash::make("schools-{$index}"),
                    'role' => 'librarian',
                    'study_language' => $language,
                    'registration_status' => 'approved',
                    'approved_at' => now(),
                    'email_verified_at' => now(),
                    'school_id' => $school->id,
                ]
            );
        }
    }

    private function languageOf(string $number): string
    {
        if (in_array($number, self::RUSSIAN, true)) {
            return 'russian';
        }

        if (in_array($number, self::UZBEK, true)) {
            return 'uzbek';
        }

        return 'tajik';
    }
}
