<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Interfaces\TaskInterface;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Classes\ApiResponseClass;
use App\Http\Resources\TaskResource;
use Illuminate\Support\Facades\DB;

class TaskController extends Controller
{

    private TaskInterface $taskInter;

    public function __construct(TaskInterface $taskInter)
    {
        $this->taskInter = $taskInter;
    }


    public function index()
    {
        if (Task::exists()){
        $data = $this->taskInter->index();
        return ApiResponseClass::sendResponse(TaskResource::collection($data), '', 200);
    }else{
        return ApiResponseClass::sendResponse('', 'False', 'Задачи не существуют', 200);
    }

    }


    public function store(StoreTaskRequest $request)
    {
        $details = [
            'id' => $request->id,
            'title' => $request->title,
            'description' => $request->description,
            'status' => $request->status,
        ];

        DB::beginTransaction();

        try {
            $task = $this->taskInter->store($details);

            DB::commit();
            return ApiResponseClass::sendResponse(new TaskResource($task), 'Задача создана', 'True', 201);

        } catch (\Exception $ex) {
            return ApiResponseClass::rollback($ex);
        }
    }


    public function show($id)
    {
        $task = $this->taskInter->getById($id);
        return ApiResponseClass::sendResponse(new TaskResource($task), 'True', '', 200);
    }


    public function update(UpdateTaskRequest $request, $id)
    {
        $updateDetails = [
            'title' => $request->title,
            'description' => $request->description,
            'status' => $request->status,
        ];
        DB::beginTransaction();

        if (Task::find($id)) {
            try {
                $task = $this->taskInter->update($updateDetails, $id);

                DB::commit();
                return ApiResponseClass::sendResponse('', 'True', 'Задача обновлена', 201);

            } catch (\Exception $ex) {
                return ApiResponseClass::rollback($ex);
            }
        } else {
            return ApiResponseClass::sendResponse('', 'False', 'Задача не найдена', 404);
        }


    }

    public function destroy($id)
    {
        if (Task::find($id)) {
            $this->taskInter->delete($id);

            return ApiResponseClass::sendResponse('', 'True', 'Задача удалена', 204);
        } else {
            return ApiResponseClass::sendResponse('', 'False', 'Задача не найдена', 404);
        }
    }
}
