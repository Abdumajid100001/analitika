<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\LibraryReportController;
use App\Http\Controllers\LibraryController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Models\Book;
use App\Models\User;
use App\Models\School;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\StatisticsController;

/*
|--------------------------------------------------------------------------
| Конструктор форм: мидлварь сохраняет ответы на поля, добавленные админом
| (input'ы с name="custom[ID_ПОЛЯ]") — без правки контроллеров.
|--------------------------------------------------------------------------
*/
class SaveCustomFieldsMiddleware
{
    public function handle(Request $request, \Closure $next)
    {
        $response = $next($request);

        if ($request->user() && $request->filled('custom')) {
            foreach ($request->input('custom', []) as $fieldId => $value) {
                \DB::table('form_values')->updateOrInsert(
                    ['user_id' => $request->user()->id, 'field_id' => (int) $fieldId],
                    [
                        'value'      => is_array($value) ? json_encode($value) : $value,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]
                );
            }
        }

        return $response;
    }
}

Route::middleware('auth')->get(
    '/admin/form-view/{school}/{key}',
    [AdminController::class, 'formView']
);
Route::post('/admin/library/anketa/store', [AdminController::class, 'storeAnketa'])->name('admin.library.anketa.store');
Route::middleware('auth')->prefix('admin')->group(function () {
    Route::get('/schools', [AdminController::class, 'schools']);
    Route::get('/schools/{school}', [AdminController::class, 'schoolCard']);
Route::post('/admin/custom-fields', [AdminController::class, 'storeCustomField'])->name('admin.custom-fields.store');
Route::delete('/admin/custom-fields/{id}', [AdminController::class, 'destroyCustomField'])->name('admin.custom-fields.destroy');
    /* ---------- конструктор форм: добавить поле ---------- */
    Route::post('/forms/fields', function (Request $request) {
        $data = $request->validate([
            'form_key'    => 'required|in:anketa,omor,report,materials',
            'label'       => 'required|string|max:190',
            'type'        => 'required|in:text,number,textarea,date',
            'placeholder' => 'nullable|string|max:190',
        ]);

        \DB::table('form_fields')->insert([
            'form_key'    => $data['form_key'],
            'label'       => $data['label'],
            'type'        => $data['type'],
            'placeholder' => $data['placeholder'] ?? null,
            'required'    => $request->boolean('required'),
            'sort'        => ((int) \DB::table('form_fields')->where('form_key', $data['form_key'])->max('sort')) + 1,
            'created_at'  => now(),
            'updated_at'  => now(),
        ]);

        return back()->with('success', 'Поле добавлено — пользователи уже видят его в форме');
    })->name('admin.forms.addField');

    /* ---------- конструктор форм: удалить поле ---------- */
    Route::post('/forms/fields/{id}/delete', function ($id) {
        \DB::table('form_fields')->where('id', $id)->delete();
        return back()->with('success', 'Поле удалено из формы');
    })->name('admin.forms.deleteField');
});

Route::post('admin/users/status', [App\Http\Controllers\AdminController::class, 'userStatus']);

Route::post('library/import/apply', [App\Http\Controllers\LibraryController::class, 'importApply'])->name('library.import.apply');

Route::middleware('auth')->group(function () {
    Route::post('/library/statistics', [StatisticsController::class, 'store'])
        ->name('library.statistics.store')
        ->middleware(SaveCustomFieldsMiddleware::class);
});

Route::get('/library/report',  [ReportController::class, 'show'])->name('library.report');

Route::post('/library/report', [ReportController::class, 'store'])
    ->name('library.report.store')
    ->middleware(SaveCustomFieldsMiddleware::class);

Route::post('/library/materials', [\App\Http\Controllers\ReportController::class, 'materialsStore'])
    ->name('library.materials.store')
    ->middleware(SaveCustomFieldsMiddleware::class);

Route::post('/library/send', [\App\Http\Controllers\ReportController::class, 'sendForms'])->name('library.send');

Route::get('/', function () {
   $books = Book::query();

$approvedUsers = User::query()->where('registration_status', 'approved');

$totalBooks = (clone $books)->count();

$languageCounts = (clone $books)
    ->selectRaw("COALESCE(NULLIF(language, ''), 'other') as language, COUNT(*) as total")
    ->groupByRaw("COALESCE(NULLIF(language, ''), 'other')")
    ->pluck('total', 'language');
    $statusCounts = User::query()
        ->selectRaw('registration_status, COUNT(*) as total')
        ->groupBy('registration_status')
        ->pluck('total', 'registration_status');

    return view('welcome', ['publicStats' => [
        'schools' => School::count(),
        'textbooks' => $totalBooks,
        'students' => 0,
        'coverage' => 0,
        'librarians' => (clone $approvedUsers)->where('role', 'librarian')->count(),
        'catalog_count' => (clone $books)->count(),
        'active_users' => (clone $approvedUsers)->count(),
        'deficit' => 0,
        'purchase_requests' => 0,
        'language_labels' => $languageCounts->keys()->map(fn ($language) => ['tajik' => 'Таджикский', 'russian' => 'Русский', 'uzbek' => 'Узбекский', 'other' => 'Другие'][$language] ?? $language)->values(),
        'language_data' => $languageCounts->values(),
        'status_labels' => $statusCounts->keys()->map(fn ($status) => ['approved' => 'Одобрены', 'pending' => 'Ожидают', 'blocked' => 'Заблокированы'][$status] ?? $status)->values(),
        'status_data' => $statusCounts->values(),
    ]]);
});

Route::get('/dashboard', function (Request $request) {
    if ($request->user()->role === 'admin') return redirect()->route('admin.index');
    return redirect()->route('library.index');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/reports/{step}', [LibraryReportController::class, 'create'])->whereNumber('step')->name('reports.create');
    Route::post('/reports/{step}', [LibraryReportController::class, 'store'])->whereNumber('step')->name('reports.store');
    Route::get('/admin', [AdminController::class, 'index'])->name('admin.index');
    Route::post('/admin/users/{user}/approve', [AdminController::class, 'approve'])->name('admin.users.approve');
    Route::patch('/admin/users/{user}/status', [AdminController::class, 'updateUserStatus'])->name('admin.users.status');
    Route::delete('/admin/users/{user}', [AdminController::class, 'destroyUser'])->name('admin.users.destroy');
    Route::post('/admin/books', [AdminController::class, 'storeBook'])->name('admin.books.store');
    Route::get('/admin/textbooks/{language}', [AdminController::class, 'language'])->name('admin.textbooks.language');
    Route::post('/admin/textbooks', [AdminController::class, 'storeTextbook'])->name('admin.textbooks.store');
    Route::post('/admin/schools', [AdminController::class, 'storeSchool'])->name('admin.schools.store');
    Route::post('/admin/schools/{school}/forms', [AdminController::class, 'storeSchoolForm'])->name('admin.schools.forms.store');
    Route::patch('/admin/schools/{school}/status', [AdminController::class, 'updateSchoolStatus'])->name('admin.schools.status');
    Route::get('/admin/purchase-requests', [AdminController::class, 'purchaseRequests'])->name('admin.purchase-requests.index');

    Route::get('/library', [LibraryController::class, 'index'])->name('library.index');
    Route::get('/library/textbooks/{language}', [LibraryController::class, 'index'])->name('library.textbooks.language');
    Route::post('/library/fund', [LibraryController::class, 'storeFund'])->name('library.fund.store');
    Route::post('/library/fund/adjust', [LibraryController::class, 'adjustFund'])->name('library.fund.adjust');
    Route::post('/library/fund/import', [LibraryController::class, 'importFundCsv'])->name('library.fund.import');
    Route::get('/library/fund/export', [LibraryController::class, 'exportFund'])->name('library.fund.export');
    Route::post('/library/fund/{book}/write-off', [LibraryController::class, 'writeOff'])->name('library.fund.write-off');
    Route::delete('/library/fund/{book}', [LibraryController::class, 'destroyFund'])->name('library.fund.destroy');
    Route::post('/library/purchase-requests', [LibraryController::class, 'purchaseRequest'])->name('library.purchase-requests.store');

    /* Анкета библиотеки — тоже сохраняем доп. поля */
    Route::post('/library/profile', [LibraryController::class, 'storeProfile'])
        ->name('library.profile.store')
        ->middleware(SaveCustomFieldsMiddleware::class);

    Route::post('/library/operations', [LibraryController::class, 'storeOperation'])->name('library.operations.store');

    /* Форма «Омор» */
    Route::post('/library/statistics', [LibraryController::class, 'storeStatistic'])
        ->name('library.statistics.store')
        ->middleware(SaveCustomFieldsMiddleware::class);

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';