<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddGenderAndAgeToProducts extends Migration
{
    public function up()
    {
        $fields = [
            'gender' => [
                'type'       => 'TEXT',
                'null'       => true,
                'comment'    => 'Stored as JSON array',
            ],
            'age_group' => [
                'type'       => 'TEXT',
                'null'       => true,
                'comment'    => 'Stored as JSON array',
            ],
        ];
        $this->forge->addColumn('pp_products', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('pp_products', ['gender', 'age_group']);
    }
}
