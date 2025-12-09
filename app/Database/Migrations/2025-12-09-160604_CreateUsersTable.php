<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateUsersTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 5,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'login' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
                'unique'     => true, // Garante que o login é único
            ],
            'senha' => [ // Armazenará o hash da senha
                'type'       => 'VARCHAR',
                'constraint' => '255',
            ],
            // Campos de Soft Delete/Timestamps:
            'created_at' => [
                'type' => 'datetime',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'datetime',
                'null' => true,
            ],
            'deleted_at' => [
                'type' => 'datetime',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true); // Define ID como chave primária
        $this->forge->createTable('usuarios'); 
    }

    public function down()
    {
        $this->forge->dropTable('usuarios');
    }
}