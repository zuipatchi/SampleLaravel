<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            新規タスク
        </h2>
    </x-slot>
    {{-- 新規作成フォーム --}}
    <div class="container mx-auto max-w-lg py-6">
        <form method="POST" action="{{ route('tasks.store') }}">
            @csrf
            {{-- 名前を入力 --}}
            <div class="mb-4">
                <label for="name" class="block">名前</label>
                <textarea
                    id="name"
                    name="name"
                    class="w-full border px-2 py-1"
                    rows="1"
                    required
                    maxlength="70"
                >{{ old('name') }}</textarea>
                <x-input-error :messages="$errors->get('name')" class="mt-1" />
            </div>

            {{-- カテゴリを選択 --}}
            <div class="mb-4">
                <label for="category_id" class="block">カテゴリ</label>
                <select id="category_id" name="category_id" class="w-full border px-2 py-1" required>
                    <option value="">選択してください</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}"
                            {{ old('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                <x-input-error :messages="$errors->get('category_id')" class="mt-1" />
            </div>

            {{-- 手順を入力 --}}
            <div class="mb-4">
                <label for="procedure" class="block">手順</label>
                <textarea
                    id="procedure"
                    name="procedure"
                    class="w-full border px-2 py-1"
                    rows="6"
                    maxlength="255"
                >{{ old('procedure') }}</textarea>
                <x-input-error :messages="$errors->get('procedure')" class="mt-1" />
            </div>

            {{-- 備考を入力 --}}
            <div class="mb-4">
                <label for="comment" class="block">備考</label>
                <textarea
                    id="comment"
                    name="comment"
                    class="w-full border px-2 py-1"
                    rows="6"
                    maxlength="255"
                >{{ old('comment') }}</textarea>
                <x-input-error :messages="$errors->get('comment')" class="mt-1" />
            </div>

            <button type="submit" class="btn-primary">保存する</button>
        </form>
    </div>
</x-app-layout>

