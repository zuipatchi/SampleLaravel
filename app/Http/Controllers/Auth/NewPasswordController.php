<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

/**
 * 新しいパスワード設定機能のコントローラー
 *
 * パスワードリセットリンクからアクセスしたユーザーに対して
 * パスワード再設定フォームの表示および新パスワードの保存処理を担当します。
 */
class NewPasswordController extends Controller
{
    /**
     * パスワードリセットフォームを表示する
     *
     * @param  Request $request リクエストインスタンス（token, email を含む）
     * @return View             reset-password ビュー
     */
    public function create(Request $request): View
    {
        return view('auth.reset-password', ['request' => $request]);
    }

    /**
     * 新しいパスワードを検証・保存する
     *
     * @param  Request           $request HTTPリクエスト
     * @return RedirectResponse リダイレクトレスポンス
     *
     * @throws \Illuminate\Validation\ValidationException バリデーションエラー時
     */
    public function store(Request $request): RedirectResponse
    {
        // リクエストのバリデーション
        $request->validate([
            'token'    => ['required'],
            'email'    => ['required', 'email'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        // パスワードリセット処理を実行
        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user) use ($request) {
                // パスワードをハッシュ化して保存し、リメンバートークンを更新
                $user->forceFill([
                    'password'        => Hash::make($request->password),
                    'remember_token'  => Str::random(60),
                ])->save();

                event(new PasswordReset($user));
            }
        );

        // リセット成功時はログイン画面へ、失敗時は入力フォームにリダイレクト
        if ($status === Password::PASSWORD_RESET) {
            return redirect()
                ->route('login')
                ->with('status', __($status));
        }

        // エラー時はメールアドレス欄だけ再入力させ、エラーメッセージを表示
        return back()
            ->withInput($request->only('email'))
            ->withErrors(['email' => __($status)]);
    }
}
