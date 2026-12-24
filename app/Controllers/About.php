<?php

namespace App\Controllers;

class About extends BaseController
{
  public function index(): string
  {
    return "<h2>Hello, World!✋</h2>";
  }
}