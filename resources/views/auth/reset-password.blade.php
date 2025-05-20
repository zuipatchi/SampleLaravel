<x-guest-layout>
    {{-- パスワードリセット用トークンをフォームに含める --}}
    <form method="POST" action="{{ route('password.store') }}">
        @csrf {{-- CSRF保護トークン --}}

        {{-- パスワードリセットトークン（URLのtokenパラメータをhiddenで送信） --}}
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        {{-- メールアドレス入力欄 --}}
        <div>
            <x-input-label for="email" :value="__('メールアドレス')" />
            <x-text-input
                id="email"
                class="block mt-1 w-full"
                type="email"
                name="email"
                :value="old('email', $request->email)" {{-- 既存のリクエスト値または入力済み値を保持 --}}
                required
                autofocus
                autocomplete="username"
            />
            {{-- メールアドレス入力時のエラー表示 --}}
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        {{-- 新しいパスワード入力欄 --}}
        <div class="mt-4">
            <x-input-label for="password" :value="__('パスワード')" />
            <x-text-input
                id="password"
                class="block mt-1 w-full"
                type="password"
                name="password"
                required
                autocomplete="new-password"
            />
            {{-- パスワード入力時のエラー表示 --}}
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        {{-- パスワード確認入力欄 --}}
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('確認のためパスワードをもう一度入力')" />
            <x-text-input
                id="password_confirmation"
                class="block mt-1 w-full"
                type="password"
                name="password_confirmation"
                required
                autocomplete="new-password"
            />
            {{-- パスワード確認入力時のエラー表示 --}}
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        {{-- リセット実行ボタン --}}
        <div class="flex items-center justify-end mt-4">
            <x-primary-button>
                {{ __('パスワードをリセットする') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
