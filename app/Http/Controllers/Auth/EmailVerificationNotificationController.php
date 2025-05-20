<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * メール検証通知再送信コントローラー
 *
 * ユーザーにメールアドレス検証用のリンクを再送信する処理を担当します。
 */
class EmailVerificationNotificationController extends Controller
{
    /**
     * 新しいメール検証通知を送信する
     *
     * @param  Request           $request HTTPリクエスト
     * @return RedirectResponse リダイレクトレスポンス
     */
    public function store(Request $request): RedirectResponse
    {
        // すでにメールアドレスが検証済みの場合はダッシュボードへリダイレクト
        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->intended(route('dashboard', absolute: false));
        }

        $request->user()->sendEmailVerificationNotification();

        // 前のページに戻しつつ、ステータスとして送信完了フラグをセッションに保存
        return back()->with('status', 'verification-link-sent');
    }
}
