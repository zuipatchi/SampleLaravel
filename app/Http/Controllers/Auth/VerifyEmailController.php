<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Auth\Events\Verified;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\RedirectResponse;

/**
 * メールアドレス検証完了処理コントローラー
 *
 * 検証リンク経由でアクセスしたユーザーのメールアドレスを
 * 検証済みとしてマークし、ダッシュボードへリダイレクトします。
 */
class VerifyEmailController extends Controller
{
    /**
     * メールアドレスを検証済みとしてマークし、リダイレクトを行う
     *
     * @param  EmailVerificationRequest  $request 検証済みリクエスト（署名・有効期限チェック済み）
     * @return RedirectResponse         検証完了後のリダイレクトレスポンス
     */
    public function __invoke(EmailVerificationRequest $request): RedirectResponse
    {
        // 既にメールアドレスが検証済みの場合
        if ($request->user()->hasVerifiedEmail()) {
            return redirect()
                ->intended(route('dashboard', absolute: false) . '?verified=1');
        }

        if ($request->user()->markEmailAsVerified()) {
            event(new Verified($request->user()));
        }

        return redirect()
            ->intended(route('dashboard', absolute: false) . '?verified=1');
    }
}
