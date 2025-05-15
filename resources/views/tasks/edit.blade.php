<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            タスク編集
        </h2>
    </x-slot>
    <!-- 編集フォーム -->
    <div class="container mx-auto max-w-lg py-6">
        <form method="POST" action="{{ route('tasks.update', $task) }}">
            @csrf
            @method('PUT')
            <div class="mb-4">
                <label for="name" class="block">名前</label>
                <textarea
                    id="name"
                    name="name"
                    class="w-full border px-2 py-1"
                    rows="6"
                    required
                >{{ old('name') }}</textarea>
                <x-input-error :messages="$errors->get('name')" class="mt-1" />
            </div>

            <button type="submit" class="btn-primary">保存する</button>
        </form>
    </div>
</x-app-layout>

