<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Редагувати новину</h2>
    </x-slot>

    <div class="py-6 max-w-4xl mx-auto px-4">
        <form method="POST" action="{{ route('news.update', $news) }}">
            @csrf
            @method('PUT')

            <label>Заголовок</label>
            <input type="text" name="title" value="{{ old('title', $news->title) }}" class="w-full border rounded mb-1" required>
            @error('title') <p class="text-red-600">{{ $message }}</p> @enderror

            <label class="block mt-3">Текст</label>
            <textarea name="body" rows="6" class="w-full border rounded mb-1" required>{{ old('body', $news->body) }}</textarea>
            @error('body') <p class="text-red-600">{{ $message }}</p> @enderror

            <x-primary-button class="mt-3">Оновити</x-primary-button>
        </form>
    </div>
</x-app-layout>