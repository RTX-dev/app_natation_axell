<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class ConnectionLogController extends Controller
{
    public function index(){
        return view('/logs-connexion');
    }
   public function logConsole(){
    if(Auth::check()){
        Log::info('Utilisateur connecté');
    }return view('/logs-connexion');
   }
}