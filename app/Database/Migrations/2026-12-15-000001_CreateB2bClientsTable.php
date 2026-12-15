<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateB2bClientsTable extends Migration
{
    public function up()
    {
        if ($this->db->tableExists('b2b_clients')) {
            return;
        }

        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'client_code' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
                'null'       => true,
            ],
            'client_name' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
            ],
            'company_name' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
            ],
            'contact_person_name' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
            ],
            'mobile_number' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
            ],
            'email_address' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
            ],
            'client_address' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'city' => [
                'type'       => 'VARCHAR',
                'constraint' => 120,
                'null'       => true,
            ],
            'state' => [
                'type'       => 'VARCHAR',
                'constraint' => 120,
                'null'       => true,
            ],
            'country' => [
                'type'       => 'VARCHAR',
                'constraint' => 120,
                'null'       => true,
                'default'    => 'India',
            ],
            'product_name' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
            ],
            'product_category' => [
                'type'       => 'VARCHAR',
                'constraint' => 150,
                'null'       => true,
            ],
            'product_description' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'additional_notes' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'status' => [
                'type'       => 'ENUM',
                'constraint' => ['active', 'inactive'],
                'default'    => 'active',
            ],
            'created_by' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'deleted_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addKey('client_code');
        $this->forge->addKey('client_name');
        $this->forge->addKey('company_name');
        $this->forge->addKey('product_category');
        $this->forge->addKey('city');
        $this->forge->addKey('status');
        $this->forge->createTable('b2b_clients', true);
    }

    public function down()
    {
        if ($this->db->tableExists('b2b_clients')) {
            $this->forge->dropTable('b2b_clients', true);
        }
    }
}
