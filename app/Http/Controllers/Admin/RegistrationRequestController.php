<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class RegistrationRequestController extends Controller
{
    /**
     * Lista tutte le richieste in stato 'pending' da approvare o rifiutare.
     */
    public function index(): View
    {
        $pendingUsers = User::where('status', 'pending')->orderBy('created_at', 'asc')->get();
        return view('admin.requests', compact('pendingUsers'));
    }

    /**
     * Approva una richiesta: l'utente potrà effettuare il login.
     */
    public function approve(User $user): RedirectResponse
    {
        $user->update(['status' => 'approved']);
        return back()->with('status', "Utente {$user->email} approvato.");
    }

    /**
     * Rifiuta una richiesta: l'utente non potrà accedere.
     */
    public function reject(User $user): RedirectResponse
    {
        $user->update(['status' => 'rejected']);
        return back()->with('status', "Utente {$user->email} rifiutato.");
    }
}
