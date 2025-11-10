<?php

namespace App\Repositories;

use App\Models\Task;
use App\Interfaces\TaskInterface;

class TaskRepository implements TaskInterface
{

    public function index()
    {
        return Task::all();
    }

    public function getById($id){

        return Task::findOrFail($id);
    }

    public function store(array $data){
        return Task::create($data);
    }

    public function update(array $data, $id){
        return Task::whereId($id)->update($data);
    }

    public function delete($id){
        return Task::destroy($id);
    }
}
