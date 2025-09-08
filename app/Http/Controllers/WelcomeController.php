<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\test;

class WelcomeController extends Controller
{
    function index()
    {
        //$model = DB::table('test')->Where('nom', 'Leroy') ->first();
        $model = Test::where('nom', 'Leroy')->first();
        return view('Welcome', ["Utilisateur"=>$model]);
    }
}
