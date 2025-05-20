<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * メールアドレス検証プロンプトコントローラー
 *
 * メールアドレス未検証のユーザーに対して
 * 検証用リンクの案内画面を表示し、
 * 検証済みであればダッシュボードへリダイレクトします。
 */
class EmailVerificationPromptController extends Controller
{
    /**
     * メールアドレス検証の案内画面を表示またはリダイレクト
     *
     * @param  Request                    $request HTTPリクエスト
     * @return RedirectResponse|View     検証済みならリダイレクト、未検証ならビューを返却
     */
    public function __invoke(Request $request): RedirectResponse|View
    {
        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->intended(route('dashboard', absolute: false));
        }

        return view('auth.verify-email');
    }
}
