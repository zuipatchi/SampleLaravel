<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * 認証済みセッションの管理コントローラー
 *
 * ログイン画面の表示、ログイン処理、及びログアウト処理を担当します。
 */
class AuthenticatedSessionController extends Controller
{
    /**
     * ログイン画面を表示する
     *
     * @return View ログインビュー
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * ログインリクエストの処理を行う
     *
     * @param  LoginRequest      $request バリデーション済みのログインリクエスト
     * @return RedirectResponse 認証後のリダイレクトレスポンス
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        // セッション固定攻撃を防ぐためにセッションIDを再生成
        $request->session()->regenerate();

        // ログイン成功後は intended URL かダッシュボードへリダイレクト
        return redirect()->intended(route('dashboard', absolute: false));
    }

    /**
     * 認証済みセッションを破棄（ログアウト）する
     *
     * @param  Request           $request HTTPリクエスト
     * @return RedirectResponse ログアウト後のリダイレクトレスポンス
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        // セッションデータを無効化
        $request->session()->invalidate();

        // CSRFトークンを再生成
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
