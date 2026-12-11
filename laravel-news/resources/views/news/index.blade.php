<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Новини</h2>
    </x-slot>

    <div class="py-6 max-w-4xl mx-auto px-4">
        @auth
            <a href="{{ route('news.create') }}"
               class="inline-block bg-gray-800 text-white px-4 py-2 rounded">Додати новину</a>
        @endauth

        @foreach ($news as $item)
            <div class="bg-white p-4 mt-4 shadow rounded">
                <a href="{{ route('news.show', $item) }}" class="text-lg font-bold">{{ $item->title }}</a>
                <p class="text-sm text-gray-500">{{ $item->user->name }}, {{ $item->created_at->format('d.m.Y') }}</p>
                <p class="mt-2">{{ \Illuminate\Support\Str::limit($item->body, 150) }}</p>
            </div>
        @endforeach

        <div class="mt-4">{{ $news->links() }}</div>
    </div>
</x-app-layout>