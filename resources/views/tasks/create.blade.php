<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            新規タスク
        </h2>
    </x-slot>
    <!-- 新規作成フォーム -->
    <div class="container mx-auto max-w-lg py-6">
        <form method="POST" action="{{ route('tasks.store') }}">
            @csrf
            <div class="mb-4">
                <label for="name" class="block">名前</label>
                <textarea
                    id="name"
                    name="name"
                    class="w-full border px-2 py-1"
                    rows="1"
                    required
                >{{ old('name') }}</textarea>
                <x-input-error :messages="$errors->get('name')" class="mt-1" />
            </div>

            <button type="submit" class="btn-primary">保存する</button>
        </form>
    </div>
</x-app-layout>

