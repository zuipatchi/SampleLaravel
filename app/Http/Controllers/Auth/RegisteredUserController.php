<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

/**
 * 新規ユーザー登録コントローラー
 *
 * ユーザー登録画面の表示と、
 * 登録処理および登録後の自動ログインを担当します。
 */
class RegisteredUserController extends Controller
{
    /**
     * 登録画面を表示する
     *
     * @return View 登録フォームビュー
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * 新規登録リクエストを処理する
     *
     * @param  Request           $request HTTPリクエスト（name, email, password, password_confirmation を含む）
     * @return RedirectResponse 登録完了後のリダイレクトレスポンス
     *
     * @throws \Illuminate\Validation\ValidationException バリデーションエラー時
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
        ]);

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('dashboard', absolute: false));
    }
}
