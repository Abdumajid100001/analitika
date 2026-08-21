<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Библиотека
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @if (session('status')) <div class="mb-4 rounded bg-green-50 p-3 text-green-800">{{ session('status') }}</div> @endif
                    @if (auth()->user()->role === 'admin')
                        <a class="text-indigo-600 underline" href="{{ route('admin.index') }}">Открыть панель администратора</a>
                    @elseif (auth()->user()->registration_status === 'pending')
                        <p>Ваша заявка отправлена администратору. Доступ к формам появится после одобрения.</p>
                    @else
                        <a class="inline-flex rounded bg-indigo-600 px-4 py-2 text-white" href="{{ route('reports.create', 1) }}">Заполнить данные библиотеки</a>
                    @endif
                </div>
            </div>
            <div class="mt-6 bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="mb-3 text-lg font-semibold">Новые книги</h3>
                @forelse ($books as $book)
                    <div class="border-b py-2"><b>{{ $book->title }}</b>@if($book->author) — {{ $book->author }}@endif <span class="text-gray-500">({{ $book->quantity }} шт.)</span></div>
                @empty <p class="text-gray-500">Администратор пока не добавил книг.</p> @endforelse
            </div>
        </div>
    </div>

    @if (auth()->user()->registration_status === 'approved' && !auth()->user()->onboarding_seen && auth()->user()->role !== 'admin')
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4">
            <div class="max-w-lg rounded-lg bg-white p-6 shadow-xl">
                <h3 class="text-xl font-bold">Регистрация одобрена</h3>
                <p class="mt-3">Подготовьте сведения о библиотеке: учреждении, площади, читальном зале, компьютерах, принтерах и фонде учебников.</p>
                <form class="mt-5" method="POST" action="{{ route('profile.update') }}">@csrf @method('PATCH')
                    <input type="hidden" name="name" value="{{ auth()->user()->name }}"><input type="hidden" name="email" value="{{ auth()->user()->email }}"><input type="hidden" name="onboarding_seen" value="1">
                    <button class="rounded bg-indigo-600 px-4 py-2 text-white">Начать заполнение</button>
                </form>
            </div>
        </div>
    @endif
</x-app-layout>
