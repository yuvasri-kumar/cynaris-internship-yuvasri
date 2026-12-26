<!doctype html><html><head><meta charset="utf-8"><title>Tasks</title></head><body><h1>Tasks</h1>
<form method="POST" action="{{ route('tasks.store') }}">@csrf<input name="title" required><button>Create</button></form>
@foreach($tasks as $task)<div>{{ $task->title }}<form method="POST" action="{{ route('tasks.destroy',$task) }}">@csrf @method('DELETE')<button>Delete</button></form></div>@endforeach
</body></html>