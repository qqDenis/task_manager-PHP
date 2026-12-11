<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $news->title }}</h2>
    </x-slot>

    <div class="py-6 max-w-4xl mx-auto px-4">
        <p class="text-sm text-gray-500">{{ $news->user->name }}, {{ $news->created_at->format('d.m.Y') }}</p>
        <p class="mt-4">{{ $news->body }}</p>

        @if ($news->user_id === auth()->id())
            <div class="mt-4 flex gap-4">
                <a href="{{ route('news.edit', $news) }}" class="text-blue-600">Редагувати</a>
                <form method="POST" action="{{ route('news.destroy', $news) }}">
                    @csrf
                    @method('DELETE')
                    <button class="text-red-600">Видалити</button>
                </form>
            </div>
        @endif

        <h3 class="mt-8 font-semibold">Коментарі</h3>

        @foreach ($news->comments as $comment)
            <div class="border-b py-2">
                <b>{{ $comment->user->name }}</b>: {{ $comment->body }}
                @if ($comment->user_id === auth()->id())
                    <form method="POST" action="{{ route('comments.destroy', $comment) }}" class="inline">
                        @csrf
                        @method('DELETE')
                        <button class="text-red-600">видалити</button>
                    </form>
                @endif
            </div>
        @endforeach

        @auth
            <form method="POST" action="{{ route('news.comments.store', $news) }}" class="mt-4">
                @csrf
                <textarea name="body" class="w-full border rounded" required></textarea>
                <x-primary-button class="mt-2">Додати коментар</x-primary-button>
            </form>
        @else
            <p class="mt-4 text-gray-500">Щоб коментувати, <a href="{{ route('login') }}" class="underline">увійдіть</a>.</p>
        @endauth
    </div>
</x-app-layout>