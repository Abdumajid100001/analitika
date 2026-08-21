<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">Данные библиотеки — форма {{ $step }} из 3</h2></x-slot>
    <div class="py-12"><div class="max-w-3xl mx-auto sm:px-6 lg:px-8"><div class="bg-white p-6 shadow-sm sm:rounded-lg">
        @if(session('status')) <div class="mb-4 rounded bg-green-50 p-3 text-green-800">{{ session('status') }}</div> @endif
        <form method="POST" action="{{ route('reports.store', $step) }}">@csrf
        @if($step === 1)
            <p class="mb-5 text-gray-600">Сведения о материальной базе библиотеки.</p>
            @foreach(['institution' => 'Наименование учреждения', 'library_area' => 'Площадь библиотеки, м²', 'readers_seats' => 'Количество мест в читальном зале', 'computers' => 'Количество компьютеров', 'printers' => 'Количество принтеров'] as $field => $label)
                <label class="mb-4 block">{{ $label }}<input name="{{ $field }}" value="{{ old($field) }}" type="{{ $field === 'institution' ? 'text' : 'number' }}" min="0" required class="mt-1 block w-full rounded border-gray-300"></label>
            @endforeach
        @elseif($step === 2)
            <p class="mb-5 text-gray-600">Отчётная форма. Список учебников, добавленных администратором. Отображается только название книги.</p>
            @if ($books->isEmpty())
                <div class="mb-6 rounded bg-yellow-50 p-4 text-yellow-800">В системе пока нет учебников. Администратор должен добавить книгу, чтобы она появилась в этой форме.</div>
            @else
                <div class="overflow-x-auto mb-6">
                    <table class="min-w-full divide-y divide-gray-200 border border-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider">№</th>
                                <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider">Название учебника</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white">
                            @foreach($books as $index => $book)
                                <tr>
                                    <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-700">{{ $index + 1 }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-700">{{ $book->title }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
            <input type="hidden" name="total_textbooks" value="{{ old('total_textbooks', $books->count()) }}">
            <input type="hidden" name="new_books" value="{{ old('new_books', 0) }}">
            <input type="hidden" name="needed_books" value="{{ old('needed_books', 0) }}">
        @else
            <p class="mb-5 text-gray-600">Финальная форма. Администратору будут отправлены только эти два поля.</p>
            <label class="mb-4 block">Общее число читателей<input name="total_readers" value="{{ old('total_readers') }}" type="number" min="0" required class="mt-1 block w-full rounded border-gray-300"></label>
            <label class="mb-4 block">Активные читатели<input name="active_readers" value="{{ old('active_readers') }}" type="number" min="0" required class="mt-1 block w-full rounded border-gray-300"></label>
        @endif
        <button class="rounded bg-indigo-600 px-4 py-2 text-white">{{ $step === 3 ? 'Отправить администратору' : 'Сохранить и открыть следующую форму' }}</button>
        </form>
    </div></div></div>
</x-app-layout>
