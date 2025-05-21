<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            タスク一覧
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- 新規タスク作成ボタン --}}
            <div class="mb-6 text-right">
                <a href="{{ route('tasks.create') }}"
                   class="inline-block bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
                    ＋ 新規タスクを追加
                </a>
            </div>

            {{-- タスクを2列グリッドで表示 --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @forelse($tasks as $task)
                    <div class="p-4 bg-white border rounded shadow-sm hover:shadow-md transition">
                        <a href="{{ route('tasks.show', $task) }}"
                           class="text-lg font-semibold text-blue-600 hover:underline block mb-2">
                            {{ $task->name }}
                        </a>
                    </div>
                @empty
                    <div class="col-span-full text-gray-500">
                        タスクがまだありません。
                    </div>
                @endforelse
            </div>
            {{-- ページネーションリンク --}}
            <div class="mt-6">
                {{ $tasks->links() }}
            </div>

        </div>
    </div>
</x-app-layout>
