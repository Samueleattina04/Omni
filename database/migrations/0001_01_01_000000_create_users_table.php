<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Crea la tabella degli utenti.
     * Campi custom:
     * - first_name / last_name: nome e cognome
     * - status: stato della richiesta ('pending', 'approved', 'rejected')
     * - is_admin: flag amministratore
     */
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            // ID autoincrement: in SQL Server diventa IDENTITY(1,1)
            $table->bigIncrements('id');

            // Dati anagrafici
            $table->string('first_name', 100); // nome
            $table->string('last_name', 100);  // cognome

            // Credenziali
            $table->string('email')->unique();
            $table->string('password');

            // Stato di approvazione: pending (default), approved, rejected
            $table->string('status', 20)->default('pending');

            // Flag admin (0/1) - in SQL Server sarà tipo BIT
            $table->boolean('is_admin')->default(false);

            // Timestamps gestiti da Laravel
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
