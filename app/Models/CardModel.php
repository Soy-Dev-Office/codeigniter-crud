<?php

namespace App\Models;

use CodeIgniter\Model;

class CardModel extends Model
{
  protected $table            = "cards";
  protected $primaryKey       = "id";
  protected $allowedFields    = ["title", "description"];

  // Dates
  protected $useTimestamps = true;
  protected $dateFormat    = "datetime";
  protected $createdField  = "created_at";
  protected $updatedField  = "updated_at";

  protected $returnType = "object";

  public function getCardsWithImages()
  {
    return $this->select("cards.*, 
        CASE 
          WHEN images.path_name != 'NULL' THEN JSON_ARRAYAGG(
            JSON_OBJECT('id', images.id, 'path_name', images.path_name)
          )
          ELSE '[]'
        END AS images"
      )
      ->join("images", "images.card_id = cards.id", "left")
      ->groupBy("cards.id")
      ->orderBy("cards.id", "DESC")
      ->findAll();
  }

  public function getCardWithImage(int $id)
  {
    return $this->select("cards.*, 
        CASE 
          WHEN images.path_name != 'NULL' THEN JSON_ARRAYAGG(
            JSON_OBJECT('id', images.id, 'path_name', images.path_name)
          )
          ELSE '[]'
        END AS images"
      )
      ->join("images", "images.card_id = cards.id", "left")
      ->where("cards.id", $id)
      ->groupBy("cards.id")
      ->orderBy("cards.id", "DESC")
      ->first();
  }
}