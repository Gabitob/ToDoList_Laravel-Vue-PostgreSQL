<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class TaskController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Welcome', [
            'tasks' => Task::query()->latest()->get(['id', 'title']),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
        ]);

        Task::query()->create($validated);

        return to_route('home');
    }

    public function destroy(Task $task): RedirectResponse
    {
        $task->delete();

        return to_route('home');
    }
}
