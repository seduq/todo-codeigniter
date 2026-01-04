<?php
namespace App\Controllers;

use CodeIgniter\Exceptions\PageNotFoundException;

class Pages extends BaseController
{
  public function view(string $page = 'home')
  {
    if (!is_file(APPPATH . 'Views/pages/' . $page . '.php')) {
      throw new PageNotFoundException($page);
    }

    return view('pages/' . $page);
  }
}
