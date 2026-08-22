<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    /** Пока заявка не одобрена, писать в отчёты нельзя */
    private function ensureApproved(Request $request): void
    {
        abort_unless(
            $request->user()?->registration_status === 'approved',
            403,
            'Заявка ещё ожидает одобрения администратора.'
        );
    }

    /** Показ формы */
    public function show()
    {
        $reportBooks = Book::orderBy('grade')->orderBy('id')->get();

        return view('library.report', compact('reportBooks')); // ← имя вашего view
    }

    /** Сохранение */
    public function store(Request $request)
    {
    $this->ensureApproved($request);

        $rows = $request->input('report', []);
        $insert = [];
        $now = now();

        foreach ($rows as $num => $r) {
            // полностью пустые строки не сохраняем
            if (collect($r)->filter(fn ($v) => filled($v))->isEmpty()) {
                continue;
            }

            $insert[] = [
                'row_number'       => $num,
                'subject'          => $r['subject'] ?? null,
                'students_2026'    => $r['students_2026'] ?? null,
                'until_2020'       => $r['until_2020'] ?? null,
                'y2021'            => $r['y2021'] ?? null,
                'y2022'            => $r['y2022'] ?? null,
                'y2023'            => $r['y2023'] ?? null,
                'y2024'            => $r['y2024'] ?? null,
                'y2025'            => $r['y2025'] ?? null,
                'y2026'            => $r['y2026'] ?? null,
                'y2027'            => $r['y2027'] ?? null,
                'total_books'      => $r['total_books'] ?? null,
                'excess'           => $r['excess'] ?? null,
                'stability_2026'   => $r['stability_2026'] ?? null,
                'coverage_percent' => $r['coverage_percent'] ?? null,
                'worn_out'         => $r['worn_out'] ?? null,
                'students_2027'    => $r['students_2027'] ?? null,
                'stability_2027'   => $r['stability_2027'] ?? null,
                'user_id'          => auth()->id(),
                'created_at'       => $now,
                'updated_at'       => $now,
            ];
        }

        DB::table('report_rows')->where('user_id', auth()->id())->delete();
        if ($insert) {
            DB::table('report_rows')->insert($insert);
        }

        return back()->with('success', 'Отчёт сохранён');
    }
    /** Сохранение эҳтиёҷоти маводҳо */
public function materialsStore(Request $request)
{
    $this->ensureApproved($request);

    $rows = $request->input('materials', []);
    $insert = [];
    $now = now();

    foreach ($rows as $num => $r) {
        if (blank($r['name'] ?? null) && blank($r['quantity'] ?? null)) {
            continue; // пустые строки не сохраняем
        }

        $insert[] = [
            'row_number'    => $num,
            'name'          => $r['name'] ?? null,
            'quantity'      => $r['quantity'] ?? null,
            'school_number' => $request->input('school_number'),
            'director'      => $request->input('director'),
            'user_id'       => auth()->id(),
            'created_at'    => $now,
            'updated_at'    => $now,
        ];
    }

    DB::table('library_materials')->where('user_id', auth()->id())->delete();
    if ($insert) {
        DB::table('library_materials')->insert($insert);
    }

    return back()->with('success', 'Маълумот нигоҳ дошта шуд');
}
/** Отправка выбранных форм администратору */
public function sendForms(Request $request)
{
    $this->ensureApproved($request);

    $allowed  = ['anketa', 'omor', 'report', 'materials'];
    $selected = array_intersect($request->input('forms', []), $allowed);

    if (!$selected) {
        return back()->with('error', 'Отметьте хотя бы одну форму для отправки');
    }

    foreach ($selected as $key) {
        \DB::table('form_submissions')->updateOrInsert(
            ['form_key' => $key, 'user_id' => auth()->id()],
            ['submitted_at' => now(), 'updated_at' => now()]
        );
    }

    return back()->with('success', 'Выбранные формы отправлены администратору');
}
}