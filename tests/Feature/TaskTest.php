<?php

use App\Models\Task;

test('tasks are displayed on the home page', function () {
    $task = Task::query()->create(['title' => 'Estudar Laravel']);

    $this->get(route('home'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->component('Welcome')
            ->has('tasks', 1)
            ->where('tasks.0.id', $task->id)
            ->where('tasks.0.title', 'Estudar Laravel'));
});

test('a task can be added', function () {
    $this->post(route('tasks.store'), ['title' => 'Estudar Laravel'])
        ->assertRedirect(route('home'));

    $this->assertDatabaseHas('tasks', ['title' => 'Estudar Laravel']);
});

test('a task can be removed', function () {
    $task = Task::query()->create(['title' => 'Estudar Laravel']);

    $this->delete(route('tasks.destroy', $task))
        ->assertRedirect(route('home'));

    $this->assertDatabaseMissing('tasks', ['id' => $task->id]);
});
