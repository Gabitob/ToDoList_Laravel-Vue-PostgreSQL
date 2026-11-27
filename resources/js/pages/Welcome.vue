<script setup lang="ts">
import { useForm, router } from '@inertiajs/vue3';

interface Task {
    id: number;
    title: string;
}

defineProps<{
    tasks: Task[];
}>();

const form = useForm({ title: '' });

function addTask() {
    form.transform((data) => ({ title: data.title.trim() })).post('/tasks', {
        preserveScroll: true,
        onSuccess: () => form.reset(),
    });
}

function removeTask(id: number) {
    router.delete(`/tasks/${id}`, { preserveScroll: true });
}
</script>

<template>
    <div class="full-screen-container">
        <div class="todo-container">
            <h1>Lista de Tarefas</h1>

            <div class="input-section">
                <input
                    v-model="form.title"
                    @keyup.enter="addTask"
                    placeholder="Digite uma nova tarefa"
                />
                <button @click="addTask" :disabled="form.processing">
                    Adicionar
                </button>
            </div>
            <p v-if="form.errors.title" role="alert">{{ form.errors.title }}</p>

            <ul>
                <li v-for="task in tasks" :key="task.id">
                    <span class="task-text">{{ task.title }}</span>
                    <button @click="removeTask(task.id)">Remover</button>
                </li>
            </ul>
        </div>
    </div>
</template>

<style scoped lang="css">
.full-screen-container {
    height: 100vh;
    width: 100vw;
    display: flex;
    justify-content: center;
    align-items: center;
}

h1 {
    margin-bottom: 20px;
    border-bottom: 2px solid #000000;
}

.todo-container {
    width: 100%;
    max-width: 400px;
    font-family: Arial, sans-serif;
    text-align: center;
    border: 5px solid #000000;
    padding: 20px;
}

.input-section {
    display: flex;
    gap: 10px;
    margin-bottom: 20px;
    background-color: #f4f4f5;
    border: 1px solid #e4e4e7;
}

.task-text {
    word-break: break-word;
    overflow-wrap: break-word;
    min-width: 0;
    text-align: left;
}

input {
    flex: 1;
    padding: 8px;
}

button {
    padding: 8px 12px;
    cursor: pointer;
    flex-shrink: 0;
}

ul {
    list-style: none;
    padding: 0;
    max-height: 60vh;
    overflow-y: auto;
    padding-right: 5px;
}

li {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    margin-bottom: 10px;
    gap: 10px;
}
</style>
