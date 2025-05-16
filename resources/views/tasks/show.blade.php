<x-app-layout>
    {{-- タスクの詳細を表示 --}}
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $task->name }}
        </h2>
        <p>
            カテゴリ: {{ $task->category->name ?? '未設定' }}
        </p>
        <p>
            手順： {{ $task->detail->procedure ?? '未設定' }}
        </p>
        <p>
            備考： {{ $task->detail->comment ?? '未設定' }}
        </p>
    </x-slot>

    <div class="container mx-auto max-w-lg py-6">

        <div class="flex flex-wrap gap-4">

            {{-- 編集ボタン --}}
            <a href="{{ route('tasks.edit', $task) }}"
               class="inline-block px-4 py-2 bg-yellow-400 text-white rounded hover:bg-yellow-500 transition">
                編集
            </a>

            {{-- 削除ボタン --}}
            <form method="POST" action="{{ route('tasks.destroy', $task) }}"
                  onsubmit="return confirm('削除してもよろしいですか？');">
                @csrf
                @method('DELETE')
                <button type="submit"
                        class="inline-block px-4 py-2 bg-red-500 text-white rounded hover:bg-red-600 transition">
                    削除
                </button>
            </form>

            {{-- 一覧へ戻る --}}
            <a href="{{ route('tasks.index') }}"
               class="inline-block px-4 py-2 bg-gray-200 text-gray-800 rounded hover:bg-gray-300 transition">
                一覧に戻る
            </a>

        </div>
    </div>
</x-app-layout>
