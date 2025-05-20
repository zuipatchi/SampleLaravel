<x-guest-layout>
    {{-- パスワードリセットの説明文 --}}
    <div class="mb-4 text-sm text-gray-600">
        {{ __('パスワードをお忘れですか？メールアドレスをお知らせいただければ、パスワードリセット用のリンクをメールでお送りしますので、新しいパスワードを設定してください。') }}
    </div>

    {{-- セッションステータスの表示 --}}
    <x-auth-session-status class="mb-4" :status="session('status')" />

    {{-- パスワードリセットリンク送信フォーム --}}
    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        {{-- メールアドレス入力欄 --}}
        <div>
            <x-input-label for="email" :value="__('メールアドレス')" />

            <x-text-input
                id="email"
                class="block mt-1 w-full"
                type="email"
                name="email"
                :value="old('email')"
                required
                autofocus
            />

            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        {{-- 送信ボタン --}}
        <div class="flex items-center justify-end mt-4">
            <x-primary-button>
                {{ __('パスワードリセットリンクを送る') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
