<?php

namespace App\Models;

use CodeIgniter\Model;

class AtividadeModel extends Model
{
    protected $table          = 'atividades';
    protected $primaryKey     = 'id';
    protected $useAutoIncrement = true;
    protected $returnType     = 'array';
    protected $useSoftDeletes = false;

    // Campos que podem ser preenchidos:
    protected $allowedFields  = [
        'user_id',
        'nome',
        'descricao',
        'data_inicio',
        'data_termino',
        'status'
    ];

    // Configurações de Timestamps
    protected $useTimestamps  = true;
    protected $dateFormat     = 'datetime';
    protected $createdField   = 'created_at';
    protected $updatedField   = 'updated_at';

    // Regras de Validação: Essenciais para garantir que os dados de tempo estejam corretos.
    protected $validationRules = [
        'nome'          => 'required|max_length[255]',
        'data_inicio'   => 'required|valid_date',
        'data_termino'  => 'required|valid_date|greater_than_field[data_inicio]', // data_termino deve ser depois de data_inicio
        'status'        => 'in_list[pendente,concluida,cancelada]',
        'user_id'       => 'required|is_natural_no_zero',
    ];

    /**
     * Busca todas as atividades pertencentes a um usuário específico.
     * @param int $userId O ID do usuário logado.
     */
    public function getAtividadesPorUsuario(int $userId)
    {
        return $this->where('user_id', $userId)
            ->orderBy('data_inicio', 'asc')
            ->findAll();
    }
}
