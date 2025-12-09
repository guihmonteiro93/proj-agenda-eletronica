<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

// --- ROTAS DE AUTENTICAÇÃO ---
$routes->get('register', 'Auth::register');    // Exibe o formulário de cadastro
$routes->post('auth/save', 'Auth::save');      // Processa o envio do formulário

$routes->get('login', 'Auth::login');          // Exibe o formulário de login
$routes->post('auth/check', 'Auth::check');    // Processa o login

// Rota de Logout (Corrigida: sem a vírgula final)
$routes->get('logout', 'Auth::logout');

// --- ROTAS PROTEGIDAS (Filtro 'auth' aplicado no Filters.php) ---
$routes->get('dashboard', 'Dashboard::index'); // Tela principal após login

// Grupo de rotas da Agenda (CRUD)
$routes->group('agenda', function ($routes) {
    // Estas rotas herdarão o filtro 'auth' aplicado no Filters.php
    $routes->get('/', 'Agenda::index');          // /agenda (Listar)
    $routes->get('new', 'Agenda::new');          // /agenda/new (Formulário de criação)
    $routes->post('save', 'Agenda::save');       // /agenda/save (Salvar/Atualizar)
});
