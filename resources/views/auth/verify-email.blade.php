<x-guest-layout>
    {{-- メールアドレス検証の案内文 --}}
    <div class="mb-4 text-sm text-gray-600">
        {{ __('ご登録ありがとうございます！開始前に、先ほどお送りしたリンクをクリックしてメールアドレスの確認をお願いいたします。メールが届いていない場合は、再度メールをお送りいたします。') }}
    </div>

    {{-- 検証リンク再送信後のステータスメッセージ表示 --}}
    @if (session('status') == 'verification-link-sent')
        <div class="mb-4 font-medium text-sm text-green-600">
            {{ __('登録時に入力したメールアドレスに新しい確認リンクが送信されました。') }}
        </div>
    @endif

    {{-- 再送信・ログアウトボタンの配置 --}}
    <div class="mt-4 flex items-center justify-between">
        {{-- 認証メール再送信フォーム --}}
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf {{-- CSRFトークン --}}
            <div>
                {{-- 再送信ボタン --}}
                <x-primary-button>
                    {{ __('もう一度認証メールを送る') }}
                </x-primary-button>
            </div>
        </form>

        {{-- ログアウトフォーム --}}
        <form method="POST" action="{{ route('logout') }}">
            @csrf {{-- CSRFトークン --}}
            {{-- ログアウトリンク風ボタン --}}
            <button
                type="submit"
                class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
            >
                {{ __('ログアウト') }}
            </button>
        </form>
    </div>
</x-guest-layout>
