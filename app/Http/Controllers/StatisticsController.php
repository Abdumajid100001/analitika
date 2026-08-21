<?php

namespace App\Http\Controllers;

use App\Models\Statistic;
use Illuminate\Http\Request;

class StatisticsController extends Controller
{
    private const LANGUAGES = ['tajik', 'uzbek', 'russian'];
    private const FIELDS    = ['classes', 'students', 'girls'];

    public function store(Request $request)
    {
        $request->validate([
            'school_number'    => ['required', 'integer', 'min:1', 'max:9999'],
            'stats'            => ['required', 'array'],
            'stats.*.*.classes'  => ['nullable', 'integer', 'min:0', 'max:999'],
            'stats.*.*.students' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'stats.*.*.girls'    => ['nullable', 'integer', 'min:0', 'max:9999'],
        ]);

        // Собираем чистые данные: 11 классов × 3 языка × 3 поля
        $stats = [];
        foreach (range(1, 11) as $grade) {
            foreach (self::LANGUAGES as $lang) {
                foreach (self::FIELDS as $field) {
                    $stats[$grade][$lang][$field] =
                        max(0, (int) $request->input("stats.$grade.$lang.$field", 0));
                }
            }
        }

        // Проверка: духтарон не больше общего числа хонандагон
        foreach ($stats as $grade => $langs) {
            foreach ($langs as $lang => $row) {
                if ($row['students'] > 0 && $row['girls'] > $row['students']) {
                    return back()->withInput()->withErrors([
                        "stats.$grade.$lang.girls" =>
                            "Синфи $grade: шумораи духтарон аз шумораи умумии хонандагон зиёд аст.",
                    ]);
                }
            }
        }

        $user  = $request->user();
        $orgId = $user->organization_id ?? null; // если у user нет organization_id — будет null

        // Одна запись на организацию: при повторном сохранении — обновляем
        Statistic::updateOrCreate(
            $orgId
                ? ['organization_id' => $orgId]
                : ['user_id' => $user->id],
            [
                'organization_id' => $orgId,
                'user_id'         => $user->id,
                'school_number'   => (int) $request->input('school_number'),
                'stats'           => $stats,
            ]
        );

        return back()->with('success', 'Маълумоти омор захира карда шуд.');
    }
}