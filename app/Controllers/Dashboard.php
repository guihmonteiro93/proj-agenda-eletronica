<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class Dashboard extends BaseController
{
    public function index()
    {
        // Pega o nome do usuário logado da sessão (que foi salvo em Auth::check)
        $data = [
            'login' => session()->get('login')
        ];
        // Retorna a View que criamos anteriormente
        return view('dashboard', $data);
    }
}
