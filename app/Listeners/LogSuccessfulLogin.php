<?php

namespace App\Listeners;

use App\Models\ConnectionLog;
use Illuminate\Auth\Events\Login;
use Illuminate\Support\Facades\Log;

class LogSuccessfulLogin
{
    public function handle(Login $event): void
    {
        $user = $event->user;

        try {
            // Vérifier si un log existe déjà dans les 5 dernières secondes
            $recentLog = ConnectionLog::where('user_id', $user->id)
                ->where('ip_address', request()->ip())
                ->where('connected_at', '>=', now()->subSeconds(5))
                ->exists();

            // Si un log existe déjà, on ne fait rien (évite le doublon)
            if ($recentLog) {
                return;
            }

            // Sinon, on crée le log
            ConnectionLog::create([
                'user_id' => $user->id,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'connected_at' => now()
            ]);

            Log::info('Utilisateur connecté', [
                'user_id' => $user->id,
                'email' => $user->email,
                'ip' => request()->ip(),
                'time' => now()
            ]);

        } catch (\Exception $e) {
            Log::error('Erreur lors du log de connexion', [
                'error' => $e->getMessage(),
                'user_id' => $user->id ?? 'inconnu'
            ]);
        }
    }
}