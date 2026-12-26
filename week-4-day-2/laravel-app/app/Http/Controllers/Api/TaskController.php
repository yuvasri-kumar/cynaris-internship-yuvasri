<?php
namespace App\\Http\\Controllers\\Api;
use App\\Http\\Controllers\\Controller;
use App\\Http\\Resources\\TaskResource;
use App\\Models\\Task;
use Illuminate\\Http\\Request;
use Illuminate\\Http\\Resources\\Json\\AnonymousResourceCollection;
use Illuminate\\Http\\Response;
class TaskController extends Controller {
 public function index(): AnonymousResourceCollection { return TaskResource::collection(Task::latest()->paginate(10)); }
 public function store(Request $request): TaskResource {
  $data=$request->validate(['title'=>'required|string|max:255','description'=>'nullable|string','is_done'=>'sometimes|boolean']);
  $task=Task::create($data); return new TaskResource($task);
 }
 public function show(Task $task): TaskResource { return new TaskResource($task); }
 public function update(Request $request, Task $task): TaskResource {
  $data=$request->validate(['title'=>'sometimes|required|string|max:255','description'=>'nullable|string','is_done'=>'sometimes|boolean']);
  $task->update($data); return new TaskResource($task->refresh());
 }
 public function destroy(Task $task): Response { $task->delete(); return response()->noContent(); }
}
