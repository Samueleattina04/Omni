<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    /**
     * Mostra la pagina di login.
     */
    public function show()
    {
        return view('auth.login');
    }

    /**
     * Effettua l'autenticazione ma consente l'accesso solo a utenti approvati.
     */
    public function authenticate(Request $request)
    {
        // Validazione base
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        // Tentativo di login
        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            // Se non approvato → logout immediato e messaggio
            if (auth()->user()->status !== 'approved') {
                Auth::logout();
                return back()->withErrors([
                    'email' => 'Il tuo account non è approvato. Attendi la conferma.',
                ])->onlyInput('email');
            }

            return redirect()->route('dashboard');
        }

        return back()->withErrors([
            'email' => 'Credenziali non valide.',
        ])->onlyInput('email');
    }

    /**
     * Logout.
     */
    public function logout(Request $request)
    {
        auth()->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login.show');
    }
}
