<x-guest-layout>
    {{-- ユーザー登録フォーム --}}
    <form method="POST" action="{{ route('register') }}">
        @csrf {{-- CSRF保護トークン --}}

        {{-- ユーザー名入力欄 --}}
        <div>
            <x-input-label for="name" :value="__('ユーザー名')" />
            <x-text-input
                id="name"
                class="block mt-1 w-full"
                type="text"
                name="name"
                :value="old('name')"
                required
                autofocus
                autocomplete="name"
            />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        {{-- メールアドレス入力欄 --}}
        <div class="mt-4">
            <x-input-label for="email" :value="__('メールアドレス')" />
            <x-text-input
                id="email"
                class="block mt-1 w-full"
                type="email"
                name="email"
                :value="old('email')"
                required
                autocomplete="username"
            />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        {{-- パスワード入力欄 --}}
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
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        {{-- ログインページへのリンク＆登録ボタン --}}
        <div class="flex items-center justify-end mt-4">
            {{-- 既にアカウントがある場合のリンク --}}
            <a
                class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                href="{{ route('login') }}"
            >
                {{ __('既に登録済みの方はこちら') }}
            </a>

            {{-- 登録実行ボタン --}}
            <x-primary-button class="ms-4">
                {{ __('登録する') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
