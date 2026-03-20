<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Mostra la dashboard utente semplice con il benvenuto personalizzato.
     */
    public function index()
    {
        $user = auth()->user();
        return view('dashboard', compact('user'));
    }
}
