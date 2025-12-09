<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\AtividadeModel;

class Agenda extends BaseController
{
    protected $atividadeModel;

    public function __construct()
    {
        $this->atividadeModel = new AtividadeModel();
    }

    // LISTAR: Exibe todas as atividades do usuário logado
    public function index()
    {
        $userId = session()->get('id');

        $data = [
            'atividades' => $this->atividadeModel->getAtividadesPorUsuario($userId),
            'login'      => session()->get('login'),
            'validation' => \Config\Services::validation()
        ];

        return view('agenda/index', $data);
    }

    // CRIAR: Exibe o formulário de criação
    public function new()
    {
        helper('form');
        return view('agenda/new', [
            'validation' => \Config\Services::validation()
        ]);
    }

    // EDICAO: Exibe o formulário para editar uma atividade
    public function edit(int $id)
    {
        $atividade = $this->findAtividade($id);

        helper('form');
        return view('agenda/edit', [
            'atividade'  => $atividade,
            'validation' => \Config\Services::validation()
        ]);
    }

    // SALVAR: Processa a criação (ID nulo) e atualização (ID preenchido)
    public function save()
    {
        $id = $this->request->getPost('id');

        if (! $this->validate($this->atividadeModel->validationRules)) {
            return redirect()->back()->withInput()->with('validation', $this->validator);
        }

        $data = [
            'id'             => $id,
            'user_id'        => session()->get('id'),
            'nome'           => $this->request->getPost('nome'),
            'descricao'      => $this->request->getPost('descricao'),
            'data_inicio'    => $this->request->getPost('data_inicio'),
            'data_termino'   => $this->request->getPost('data_termino'),
            'status'         => $this->request->getPost('status') ?? 'pendente',
        ];

        $this->atividadeModel->save($data);

        $message = $id ? 'Atividade atualizada com sucesso!' : 'Atividade criada com sucesso!';

        return redirect()->to(base_url('agenda'))->with('success', $message);
    }

    // EXCLUIR
    public function delete(int $id)
    {
        $this->findAtividade($id); // Garante que a atividade existe e pertence ao usuário

        $this->atividadeModel->delete($id);

        return redirect()->to(base_url('agenda'))->with('success', 'Atividade excluída com sucesso!');
    }

    // Método auxiliar PROTEGIDO: Encontra a atividade E verifica a permissão
    protected function findAtividade(int $id)
    {
        $atividade = $this->atividadeModel->find($id);

        if (! $atividade) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Atividade não encontrada.');
        }

        // 🚨 Segurança: Verifica se a atividade pertence ao usuário logado
        if ($atividade['user_id'] != session()->get('id')) {
            // Redireciona com erro se não pertencer
            return redirect()->to(base_url('agenda'))->with('error', 'Acesso negado.');
        }

        return $atividade;
    }
}
