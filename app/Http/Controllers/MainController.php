<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class MainController extends Controller
{
    public function home(): View
    {
        return view('home');
    }

    public function showClients(): View
    {
        $clients = [
            ['id' => 1, 'name' => 'Aislan Penha', 'phone' => '9 8840-4291'],
            ['id' => 2, 'name' => 'Marcos Sódre', 'phone' => '9 8716-5555'],
            ['id' => 3, 'name' => 'José da Silva', 'phone' => '9 8793-9877'],
            ['id' => 4, 'name' => 'Ilson Mateus', 'phone' => '9 8543-2211'],
        ];
        return view('clients', compact('clients'));
    }
}
