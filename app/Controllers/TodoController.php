<?php
namespace App\Controllers;

use CodeIgniter\Exceptions\PageNotFoundException;

use App\Controllers\BaseController;
use App\Models\TodoModel;

class TodoController extends BaseController
{
  public function index()
  {
    $model = model(TodoModel::class);
    $data['todos'] = $model->findAll(100);
    return $this->render('todos/index', $data);
  }

  public function show(?string $id = null)
  {
    if ($id === null) {
      throw PageNotFoundException::forPageNotFound('Todo ID is required.');
    }

    $model = model(TodoModel::class);
    $data['todo'] = $model->find($id);

    if (!$data['todo']) {
      throw PageNotFoundException::forPageNotFound(
        "Todo item with ID $id not found.",
      );
    }
    return parent::render('todos/show', $data);
  }
}
