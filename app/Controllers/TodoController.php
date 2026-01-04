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
    return view('todos/index', $data);
  }

  public function new()
  {
    return view('todos/form');
  }

  public function edit($id = null) {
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
    return view('todos/form', $data);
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
    return view('todos/show', $data);
  }

  public function create()
  {
    $valid = $this->validate([
      'task' => 'required|max_length[255]',
    ]);
    if (!$valid) {
      return redirect()
        ->back()
        ->withInput()
        ->with('errors', $this->validator->getErrors());
    }
    $model = model(TodoModel::class);
    $data = [
      'task' => $this->request->getPost('task'),
      'is_completed' => 0,
    ];
    $model->insert($data);
    return redirect()->to(site_url('todos'));
  }

  public function update(?string $id = null)
  {
    if ($id === null) {
      throw PageNotFoundException::forPageNotFound('Todo ID is required.');
    }

    $model = model(TodoModel::class);

    $data = [
      'task' => $this->request->getPost('task'),
      'is_completed' => $this->request->getPost('is_completed') ? 1 : 0,
    ];

    $model->update($id, $data);

    return redirect()->to(site_url('todos/' . $id));
  }

  public function delete(?string $id = null)
  {
    if ($id === null) {
      throw PageNotFoundException::forPageNotFound('Todo ID is required.');
    }

    $model = model(TodoModel::class);
    $model->delete($id);

    return redirect()->to(site_url('todos'));
  }

  public function complete(?string $id = null)
  {
    if ($id === null) {
      throw PageNotFoundException::forPageNotFound('Todo ID is required.');
    }

    $model = model(TodoModel::class);
    $todo = $model->find($id);

    if (!$todo) {
      throw PageNotFoundException::forPageNotFound(
        "Todo item with ID $id not found.",
      );
    }

    $model->update($id, ['is_completed' => 1]);

    return redirect()->to(site_url('todos/' . $id));
  }
}
