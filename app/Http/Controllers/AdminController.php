<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Cliente;
use App\Models\Inversionista;
use App\Models\Prestamo;


class AdminController extends Controller
{
    //
    public function index(){

        //return view("admin.index");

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
