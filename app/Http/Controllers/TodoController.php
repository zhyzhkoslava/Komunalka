<?php

namespace App\Http\Controllers;

use App\Http\Requests\TodoStoreRequest;
use App\Http\Requests\TodoUpdateRequest;
use App\Models\Todo;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class TodoController extends Controller
{
    public function index(): Response
    {
        $todos = Todo::query()->orderBy('position')->orderByDesc('id')->get();

        return Inertia::render('Todos/Index', [
            'todos' => $todos,
            'counters' => [
                'all' => $todos->count(),
                'done' => $todos->where('is_done', true)->count(),
            ],
        ]);
    }

    public function store(TodoStoreRequest $request): RedirectResponse
    {
        $maxPosition = (int) Todo::query()->max('position');

        Todo::query()->create([
            'title' => $request->string('title')->toString(),
            'position' => $maxPosition + 1,
        ]);

        return back();
    }

    public function update(TodoUpdateRequest $request, Todo $todo): RedirectResponse
    {
        $todo->fill($request->validated());
        $todo->save();

        return back();
    }

    public function destroy(Todo $todo): RedirectResponse
    {
        $todo->delete();
        return back();
    }

    public function toggle(Todo $todo): RedirectResponse
    {
        $todo->is_done = ! $todo->is_done;
        $todo->save();
        return back();
    }

    public function reorder(): RedirectResponse
    {
        $data = request()->validate([
            'order' => ['required', 'array'],
            'order.*.id' => ['required', 'integer', 'exists:todos,id'],
            'order.*.position' => ['required', 'integer', 'min:0'],
        ]);

        foreach ($data['order'] as $item) {
            Todo::query()->whereKey($item['id'])->update(['position' => $item['position']]);
        }

        return back();
    }
}
