<?php

namespace App\Http\Controllers;

use App\Models\ConnectionLog;
use Illuminate\Http\Request;

class ConnectionLogController extends Controller
{
    public function index(Request $request)
    {
        $query = ConnectionLog::with('user.role')
            ->orderBy('connected_at', 'desc');

        // Filtrer par rôle si demandé
        if ($request->has('role') && $request->role !== 'all') {
            $query->whereHas('user.role', function($q) use ($request) {
                $q->where('nom', $request->role);
            });
        }

        // Pagination
        $logs = $query->paginate(20);

        // Statistiques
        $stats = [
            'total' => ConnectionLog::count(),
            'today' => ConnectionLog::whereDate('connected_at', today())->count(),
            'coaches' => ConnectionLog::whereHas('user.role', function($q) {
                $q->where('nom', 'Coach');
            })->count(),
            'sportifs' => ConnectionLog::whereHas('user.role', function($q) {
                $q->where('nom', 'Sportif');
            })->count(),
        ];

        return view('connection-logs', compact('logs', 'stats'));
    }
}