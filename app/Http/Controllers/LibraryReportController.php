<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\LibraryReport;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LibraryReportController extends Controller
{
    public function create(Request $request, int $step): View
    {
        abort_unless($request->user()->registration_status === 'approved', 403);
        abort_unless(in_array($step, [1, 2, 3], true), 404);
        if ($step > 1 && ! LibraryReport::where('user_id', $request->user()->id)->where('step', $step - 1)->exists()) {
            return redirect()->route('reports.create', $step - 1);
        }
        return view('reports.form', ['step' => $step, 'language' => $request->user()->study_language, 'books' => Book::latest()->get()]);
    }

    public function store(Request $request, int $step): RedirectResponse
    {
        abort_unless($request->user()->registration_status === 'approved', 403);
        $rules = match ($step) {
            1 => ['institution' => ['required', 'string', 'max:255'], 'library_area' => ['required', 'numeric', 'min:0'], 'readers_seats' => ['required', 'integer', 'min:0'], 'computers' => ['required', 'integer', 'min:0'], 'printers' => ['required', 'integer', 'min:0']],
            2 => ['total_textbooks' => ['required', 'integer', 'min:0'], 'new_books' => ['required', 'integer', 'min:0'], 'needed_books' => ['required', 'integer', 'min:0']],
            3 => ['total_readers' => ['required', 'integer', 'min:0'], 'active_readers' => ['required', 'integer', 'min:0']],
            default => abort(404),
        };
        $data = $request->validate($rules);
        if ($step === 2) $data['language'] = $request->user()->study_language;
        LibraryReport::updateOrCreate(['user_id' => $request->user()->id, 'step' => $step], ['data' => $data, 'submitted_at' => now()]);
        return $step < 3
            ? redirect()->route('reports.create', $step + 1)->with('status', 'Форма сохранена. Открыта следующая форма.')
            : redirect()->route('dashboard')->with('status', 'Отчёт отправлен администратору.');
    }
}
