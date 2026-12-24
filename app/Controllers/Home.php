<?php

namespace App\Controllers;

use App\Models\CardModel;
use App\Models\ImageModel;

class Home extends BaseController
{
  public function index(): string
  {
    $cardModel = new CardModel();
    $data["cards"] = $cardModel->getCardsWithImages();

    return view('home', $data);
  }

  public function store()
  {
    try {
      $isValid = $this->validateData($this->request->getPost(), [
        "title"  => "required"
      ]);
      if(!$isValid) throw new \Exception("Save failed!");

      $cardModel = new CardModel();
      $cardModel->insert([
        "title"  => $this->request->getPost("title"),
        "description" => $this->request->getPost("description")
      ]);

      $imageModel = new ImageModel();

      $files = $this->request->getFileMultiple("files");
      if($files[0]->isValid()) {
        foreach($files as $file) {
          $random_name = "file_".$file->getRandomName();
          $file->move(FCPATH."uploads", $random_name);

          $imageModel->insert([
            "path_name"  => "uploads/".$random_name,
            "card_id" => $cardModel->getInsertID()
          ]);
        }
      }

      session()->setFlashdata("success", "Saved successfully!");
      return redirect()->to("/");

    }catch (\Throwable $e) {
      session()->setFlashdata("errors", $e->getMessage());
      return redirect()->to("/");
    }
  }

  public function edit(int $id)
  {
    $cardModel = new CardModel();

    $data["cards"] = $cardModel->getCardsWithImages();
    $data["card"] = $cardModel->getCardWithImage($id);

    return view("home", $data).view("edit_modal", $data);
  }

  public function update(int $id)
  {
    try {
      $isValid = $this->validateData($this->request->getPost(), [
        "title"  => "required"
      ]);
      if(!$isValid) throw new \Exception("Update failed!");

      $cardModel = new CardModel();
      $cardModel->update($id, [
        "title"  => $this->request->getPost("title"),
        "description" => $this->request->getPost("description")
      ]);

      $imageModel = new ImageModel();
      $images_id = $this->request->getPost("images_id") ?? [];
      $imageModel->where("card_id", $id)->whereNotIn("id", $images_id)->delete();

      $files = $this->request->getFileMultiple("files");
      if($files[0]->isValid()) {
        foreach($files as $file) {
          $random_name = "file_".$file->getRandomName();
          $file->move(FCPATH."uploads", $random_name);
    
          $imageModel->insert([
            "path_name"  => "uploads/".$random_name,
            "card_id" => $id
          ]);
        }
      }

      session()->setFlashdata("success", "Update successfully!");
      return redirect()->to("/");

    }catch (\Throwable $e) {
      session()->setFlashdata("errors", $e->getMessage());
      return redirect()->to("/");
    }
  }

  public function delete(int $id)
  {
    $cardModel = new CardModel();
    $cardModel->delete($id);
    
    session()->setFlashdata("success", "Delete successfully!");
    return redirect()->to("/");
  }
}
