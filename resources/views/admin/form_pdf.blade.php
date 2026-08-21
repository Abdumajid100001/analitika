<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <title>{{ $title }} — {{ $schoolLabel }}</title>
    <style>
        /* DejaVu Sans — единственный шрифт dompdf с полной кириллицей,
           включая таджикские ӣ ӯ ҳ қ ҷ ғ */
        * { font-family: "DejaVu Sans", sans-serif; }
        body { font-size: 11px; color: #1a1a1a; margin: 0; padding: 24px; }
        h1 { font-size: 16px; margin: 0 0 4px; }
        .meta { font-size: 11px; color: #555; margin: 0 0 2px; }
        table { border-collapse: collapse; width: 100%; margin-top: 14px; }
        th, td { border: 1px solid #bbb; padding: 6px 8px; text-align: left; vertical-align: top; }
        th { background: #f0f2f5; font-size: 10px; text-transform: uppercase; letter-spacing: .04em; }
        td.num { width: 34px; text-align: center; color: #666; }
        td.val { width: 34%; }
        tr.custom td { background: #fcfaf2; }
        .badge { font-size: 9px; color: #8a6d1f; border: 1px solid #d9a62e; border-radius: 3px; padding: 0 3px; }
        .empty { margin-top: 14px; color: #777; }
        @if (!empty($web))
        body { background: #f4f6f8; padding: 30px; }
        .box { background: #fff; border: 1px solid #ddd; border-radius: 10px; padding: 24px; max-width: 900px; margin: 0 auto; }
        .dl { display: inline-block; margin-top: 16px; padding: 9px 16px; background: #1f6feb; color: #fff;
              text-decoration: none; border-radius: 8px; font-size: 12px; font-weight: 600; }
        @endif
    </style>
</head>
<body>
@if (!empty($web)) <div class="box"> @endif

    <h1>{{ $title }}</h1>
    <p class="meta"><strong>Школа:</strong> {{ $schoolLabel }}</p>
    <p class="meta"><strong>Отправлена:</strong> {{ $submittedAt ?: '—' }}</p>

    @if (count($rows))
        <table>
            <thead>
                <tr>
                    <th>№</th>
                    <th>Поле</th>
                    <th>Значение</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($rows as $row)
                    <tr @class(['custom' => !empty($row['custom'])])>
                        <td class="num">{{ $row['n'] }}.</td>
                        <td>
                            {{ $row['label'] }}
                            @if (!empty($row['custom'])) <span class="badge">+</span> @endif
                        </td>
                        <td class="val">{{ $row['value'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p class="empty">Данные формы не найдены.</p>
    @endif

    @if (!empty($web))
        <a class="dl" href="{{ request()->fullUrlWithQuery(['pdf' => 1]) }}">Скачать PDF</a>
    </div>
    @endif
</body>
</html>
