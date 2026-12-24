<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\Database\RawSql;

class CreateImagesTable extends Migration
{
  public function up()
  {
    $this->forge->addField([
      "id" => [
        "type"           => "INTEGER",
        "unsigned"       => true,
        "auto_increment" => true,
      ],
      "path_name" => [
        "type"       => "TEXT",
        "null"       => true,
      ],
      "card_id" => [
        "type"           => "INTEGER",
        "unsigned"       => true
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
    $this->forge->addForeignKey("card_id", "cards", "id", "CASCADE", "CASCADE");
    $this->forge->createTable("images");
  }

  public function down()
  {
    //
  }
}
