<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsApproved
{
    /**
     * Impedisce l'accesso agli utenti non approvati (status != 'approved').
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->check() && auth()->user()->status !== 'approved') {
            // Se l'utente è pending o rejected, effettuo logout e mostro messaggio
            auth()->logout();
            return redirect()->route('login.show')
                ->withErrors(['email' => 'Il tuo account non è ancora approvato o è stato rifiutato.']);
        }
        return $next($request);
    }
}
