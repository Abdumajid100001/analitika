<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

/**
 * Сохраняет ответы на поля, добавленные администратором через конструктор
 * (input'ы с name="custom[ID_ПОЛЯ]") — без правки контроллеров форм.
 */
class SaveCustomFields
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if ($request->user() && $request->filled('custom')) {
            foreach ($request->input('custom', []) as $fieldId => $value) {
                DB::table('form_values')->updateOrInsert(
                    ['user_id' => $request->user()->id, 'field_id' => (int) $fieldId],
                    [
                        'value' => is_array($value) ? json_encode($value, JSON_UNESCAPED_UNICODE) : $value,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]
                );
            }
        }

        return $response;
    }
}
