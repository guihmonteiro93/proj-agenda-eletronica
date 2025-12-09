<?php namespace App\Models;

use CodeIgniter\Model;

class UsuarioModel extends Model
{
    protected $table          = 'usuarios';
    protected $primaryKey     = 'id';
    protected $useAutoIncrement = true;
    protected $returnType     = 'array'; 
    protected $useSoftDeletes = true; 
    
    // Campos que podem ser preenchidos:
    protected $allowedFields  = ['login', 'senha']; 
    
    // Configurações de Timestamps
    protected $useTimestamps  = true;
    protected $dateFormat     = 'datetime';
    protected $createdField   = 'created_at';
    protected $updatedField   = 'updated_at';
    protected $deletedField   = 'deleted_at';
    
    // HOOKS: Chame esta função antes de inserir ou atualizar dados
    protected $beforeInsert   = ['hashPassword'];
    protected $beforeUpdate   = ['hashPassword'];
    
    /**
     * Hash da senha do usuário antes de salvar no banco de dados.
     */
    protected function hashPassword(array $data)
    {
        // Se a senha estiver presente nos dados, faz o hash
        if (isset($data['data']['senha'])) {
            $data['data']['senha'] = password_hash($data['data']['senha'], PASSWORD_DEFAULT);
        }
    
        return $data;
    }
}