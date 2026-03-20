<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    /**
     * Mostra la pagina di registrazione.
     */
    public function show()
    {
        return view('auth.register');
    }

    /**
     * Registra un utente in stato 'pending' (non può accedere finché un admin non approva).
     */
    public function store(Request $request)
    {
        // Validazione campi lato server
        $request->validate([
            'first_name' => 'required|string|max:100',
            'last_name'  => 'required|string|max:100',
            'email'      => 'required|email|unique:users,email',
            'password'   => 'required|min:8|confirmed',
        ]);

        // Creazione utente in stato 'pending'
        User::create([
            'first_name' => $request->first_name,
            'last_name'  => $request->last_name,
            'email'      => $request->email,
            'password'   => Hash::make($request->password),
            'status'     => 'pending',  // richiesta in attesa
            'is_admin'   => false,
        ]);

        // Messaggio informativo
        return redirect()->route('login.show')
            ->with('status', 'Registrazione inviata. Attendi l’approvazione da un amministratore.');
    }
}
