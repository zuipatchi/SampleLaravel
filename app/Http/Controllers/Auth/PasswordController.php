<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

/**
 * パスワード更新機能用コントローラー
 *
 * 認証済みユーザーが現在のパスワードを確認したうえで
 * 新しいパスワードへ更新する処理を担当します。
 */
class PasswordController extends Controller
{
    /**
     * ユーザーのパスワードを更新する
     *
     * @param  Request           $request HTTPリクエスト（current_password, password, password_confirmation を含む）
     * @return RedirectResponse 更新完了後のリダイレクトレスポンス
     */
    public function update(Request $request): RedirectResponse
    {
        // バリデーションルールを指定し、current_password（現在のパスワード）の確認と
        // 新パスワードの複雑性・確認入力を検証
        $validated = $request->validateWithBag('updatePassword', [
            'current_password' => ['required', 'current_password'],
            'password'         => ['required', Password::defaults(), 'confirmed'],
        ]);

        $request->user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        // 「password-updated」ステータスをセッションに保存して前のページへリダイレクト
        return back()->with('status', 'password-updated');
    }
}
