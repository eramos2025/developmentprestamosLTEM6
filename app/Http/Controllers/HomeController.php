<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use PhpParser\Node\Name;
use App\Models\User;
use App\Models\Cliente;
use App\Models\Inversionista;
use App\Models\Prestamo;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $usuario = Auth::user()->name;
        $total_usuarios = User::count();
        $total_clientes = Cliente::count();
        $total_inversionistas = Inversionista::count();
        $total_prestamos = Prestamo::count();

         //$usuarios = User::all();

        //return view('home',compact('usuario'));
        return view('admin.index',compact('usuario','total_usuarios','total_clientes','total_inversionistas','total_prestamos'));
        
    }
}
