<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\View\View;

/**
 * パスワードリセットリンク送信機能コントローラー
 *
 * ユーザーがパスワードを忘れた場合に
 * リセットリンクをメールで送信する処理を担当します。
 */
class PasswordResetLinkController extends Controller
{
    /**
     * パスワードリセットリンク送信フォームを表示する
     *
     * @return View 忘れたパスワード入力ビュー
     */
    public function create(): View
    {
        return view('auth.forgot-password');
    }

    /**
     * パスワードリセットリンク送信リクエストを処理する
     *
     * @param  Request           $request HTTPリクエスト（email を含む）
     * @return RedirectResponse リダイレクトレスポンス
     *
     * @throws \Illuminate\Validation\ValidationException バリデーションエラー時
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        $status = Password::sendResetLink(
            $request->only('email')
        );

        // 送信成功かどうかでリダイレクト先とメッセージを分岐
        if ($status === Password::RESET_LINK_SENT) {
            // 成功：ステータスメッセージをセッションに保存して戻る
            return back()->with('status', __($status));
        }

        // 失敗：入力値を保持しつつ、エラーメッセージを表示
        return back()
            ->withInput($request->only('email'))
            ->withErrors(['email' => __($status)]);
    }
}
