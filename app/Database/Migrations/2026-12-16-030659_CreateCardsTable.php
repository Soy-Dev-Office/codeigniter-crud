<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\Database\RawSql;

class CreateCardsTable extends Migration
{
  public function up()
  {
    $this->forge->addField([
      "id" => [
        "type"           => "INTEGER",
        "unsigned"       => true,
        "auto_increment" => true,
      ],
      "title" => [
        "type"       => "VARCHAR",
        "constraint" => "255",
        "null"       => false,
      ],
      "description" => [
        "type" => "TEXT",
        "null" => true,
        "default" => "",
      ],
      "created_at" => [
        "type" => "DATETIME",
        "null" => true,
        "default" => new RawSql("CURRENT_TIMESTAMP"),
      ],
      "updated_at" => [
        "type" => "DATETIME",
        "null" => true,
        "default" => new RawSql("CURRENT_TIMESTAMP"),
      ],
    ]);

    $this->forge->addPrimaryKey("id");
    $this->forge->addUniqueKey("title");
    $this->forge->createTable("cards");
  }

  public function down()
  {
    //
  }
}
