<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    /**
     * Exibe o formulário de login.
     */
    public function showLoginForm()
    {
        return view('auth.login'); // ajuste para o caminho correto da sua view
    }

    /**
     * Processa a tentativa de login.
     */
    public function login(Request $request)
    {
        $request->validate([
            'login' => 'required|string',
            'senha' => 'required|string',
        ]);

        // Tenta encontrar o usuário pelo campo 'login' (pode ser e-mail ou nome de usuário)
        $user = User::where('login', $request->login)
            ->orWhere('email', $request->login)
            ->first();

        if ($user && Hash::check($request->senha, $user->password)) {
            Auth::login($user, $request->has('remember'));

            // Redireciona para a página pretendida ou para a home
            return redirect()->intended(route('home'))
                ->with('success', 'Login realizado com sucesso!');
        }

        return back()->withErrors([
            'login' => 'As credenciais informadas não correspondem aos nossos registros.',
        ])->withInput($request->only('login'));
    }

    /**
     * Realiza o logout do usuário.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'Você saiu do sistema.');
    }
}
