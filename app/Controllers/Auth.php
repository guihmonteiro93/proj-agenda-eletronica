<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UsuarioModel; // Importa o Model do usuário

class Auth extends BaseController
{
    // Método para exibir o formulário de Cadastro
    public function register()
    {
        helper('form');

        $data = ['validation' => \Config\Services::validation()];

        return view('register', $data);
    }

    // Método para processar o Cadastro
    public function save()
    {
        // 1. Regras de Validação (Omitido para brevidade)
        $rules = [
            'login' => ['rules' => 'required|min_length[3]|max_length[100]|is_unique[usuarios.login]', 'errors' => ['required' => 'O campo Login é obrigatório.', 'min_length' => 'O Login deve ter no mínimo 3 caracteres.', 'is_unique' => 'Este Login já está sendo utilizado.']],
            'senha' => ['rules' => 'required|min_length[5]', 'errors' => ['required' => 'O campo Senha é obrigatório.', 'min_length' => 'A Senha deve ter no mínimo 5 caracteres.']],
            'conf_senha' => ['rules' => 'required|matches[senha]', 'errors' => ['required' => 'O campo Confirmação de Senha é obrigatório.', 'matches' => 'As senhas não coincidem.']],
        ];

        // 2. Executar a Validação
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('validation', $this->validator);
        }

        // 3. Se a Validação for Sucedida:
        $model = new UsuarioModel();

        $data = ['login' => $this->request->getPost('login'), 'senha' => $this->request->getPost('senha')];

        $model->save($data);

        // 4. Redirecionar para Login com mensagem de sucesso
        // REVERSÃO: Voltando para URL limpa /login
        return redirect()->to('/login')->with('success', 'Cadastro realizado com sucesso! Faça login.');
    }

    // Método para exibir o formulário de Login
    public function login()
    {
        helper('form');
        $data = [];
        return view('login', $data);
    }

    // Método para processar o Login (Check)
    public function check()
    {
        // 1. Regras de Validação (Omitido para brevidade)
        $rules = ['login' => 'required', 'senha' => 'required'];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Por favor, preencha todos os campos.');
        }

        // 2. Tentar Encontrar o Usuário
        $model = new UsuarioModel();
        $login = $this->request->getPost('login');
        $senha = $this->request->getPost('senha');
        $user = $model->where('login', $login)->first();

        // 3. Verificar Usuário e Senha
        if (! $user || ! password_verify($senha, $user['senha'])) {
            return redirect()->back()->withInput()->with('error', 'Login ou Senha inválidos.');
        }

        // 4. Sucesso: Criar Sessão e Redirecionar
        $sessionData = ['id' => $user['id'], 'login' => $user['login'], 'isLoggedIn' => TRUE];
        session()->set($sessionData);

        // REVERSÃO: Voltando para URL limpa /dashboard
        return redirect()->to('/dashboard');
    }

    // Método para deslogar
    public function logout()
    {
        session()->destroy();

        // REVERSÃO: Voltando para URL limpa /login
        return redirect()->to('/login')->with('success', 'Você foi desconectado com sucesso.');
    }
}
