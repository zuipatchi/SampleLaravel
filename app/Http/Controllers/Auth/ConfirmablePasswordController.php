<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/**
 * パスワード再確認機能用コントローラー
 *
 * 重要操作前にユーザーのパスワードを再度確認するための画面表示と処理を担当します。
 */
class ConfirmablePasswordController extends Controller
{
    /**
     * パスワード確認画面を表示する
     *
     * @return View 確認用パスワード入力ビュー
     */
    public function show(): View
    {
        return view('auth.confirm-password');
    }

    /**
     * 入力されたパスワードを検証し、セッションに認証済みフラグを保存する
     *
     * @param  Request           $request HTTPリクエスト
     * @return RedirectResponse 認証後のリダイレクトレスポンス
     *
     * @throws ValidationException パスワード検証に失敗した場合
     */
    public function store(Request $request): RedirectResponse
    {
        // 現在ログイン中のユーザーのメールアドレスと入力パスワードで検証
        if (! Auth::guard('web')->validate([
            'email'    => $request->user()->email,
            'password' => $request->password,
        ])) {
            // 検証失敗時はエラーを返す
            throw ValidationException::withMessages([
                'password' => __('auth.password'),
            ]);
        }

        // パスワード確認済みのタイムスタンプをセッションに保存
        $request->session()->put('auth.password_confirmed_at', time());

        return redirect()->intended(route('dashboard', absolute: false));
    }
}
