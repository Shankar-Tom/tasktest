<?php

use App\Models\Task;
use Livewire\Volt\Component;
use Livewire\Attributes\Validate;
use Livewire\Attributes\Title;
new class extends Component {
    #[Validate('required|string|min:1|max:255')]
    public string $title = '';

    // Alert state
    public string $alertMessage = '';
    public string $alertType = ''; // 'success' | 'error'

    public function with(): array
    {
        return [
            'tasks' => Task::latest()->get(),
        ];
    }

    public function addTask(): void
    {
        $this->validate();

        Task::create([
            'title' => trim($this->title),
            'completed' => false,
        ]);

        $this->reset('title');
        $this->showAlert('Task added successfully.', 'success');
    }

    public function toggle(int $id): void
    {
        $task = Task::findOrFail($id);
        $task->update(['completed' => !$task->completed]);

        $status = $task->completed ? 'completed' : 'marked as incomplete';
        $this->showAlert("{$task->title} {$status}.", 'success');
    }

    public function dismissAlert(): void
    {
        $this->reset('alertMessage', 'alertType');
    }

    private function showAlert(string $message, string $type): void
    {
        $this->alertMessage = $message;
        $this->alertType = $type;
    }
}; ?>

<div class="min-h-screen bg-gray-50 py-10 px-4">
    <div class="max-w-3xl mx-auto space-y-6">

        {{-- Page heading --}}
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Task Manager</h1>
            <p class="mt-1 text-sm text-gray-500">Add tasks below and track their completion.</p>
        </div>

        {{-- Alert --}}
        @if ($alertMessage)
            <div class="flex items-start justify-between gap-4 rounded-lg px-4 py-3 text-sm font-medium
                       {{ $alertType === 'success'
                           ? 'bg-green-50 text-green-800 border border-green-200'
                           : 'bg-red-50 text-red-800 border border-red-200' }}"
                role="alert">
                <div class="flex items-center gap-2">
                    @if ($alertType === 'success')
                        <svg class="h-4 w-4 shrink-0 text-green-500" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                    @else
                        <svg class="h-4 w-4 shrink-0 text-red-500" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    @endif
                    {{ $alertMessage }}
                </div>
                <button wire:click="dismissAlert" class="text-gray-400 hover:text-gray-600 transition"
                    aria-label="Dismiss">
                    &times;
                </button>
            </div>
        @endif

        {{-- Add task card --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h2 class="text-lg font-semibold text-gray-800 mb-4">Add a New Task</h2>

            <form wire:submit="addTask" class="flex flex-col sm:flex-row gap-3">
                <div class="flex-1">
                    <input type="text" wire:model="title" placeholder="Enter task title…"
                        class="w-full rounded-lg border border-gray-300 bg-gray-50 px-4 py-2.5
                               text-sm text-gray-900 placeholder-gray-400
                               focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200
                               transition outline-none
                               @error('title') border-red-400 focus:border-red-500 focus:ring-red-200 @enderror">
                    @error('title')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit"
                    class="inline-flex items-center justify-center gap-2 rounded-lg
                           bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white
                           hover:bg-indigo-700 focus:outline-none focus:ring-2
                           focus:ring-indigo-500 focus:ring-offset-2 transition">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Add Task
                </button>
            </form>
        </div>

        {{-- Tasks table card --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                <h2 class="text-lg font-semibold text-gray-800">All Tasks</h2>
                <span class="text-xs font-medium text-gray-500 bg-gray-100 rounded-full px-2.5 py-1">
                    {{ $tasks->count() }} {{ Str::plural('task', $tasks->count()) }}
                </span>
            </div>

            @if ($tasks->isEmpty())
                <div class="flex flex-col items-center justify-center py-16 text-center text-gray-400">
                    <svg class="h-10 w-10 mb-3 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2
                                 M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                    <p class="text-sm font-medium">No tasks yet.</p>
                    <p class="text-xs mt-1">Add your first task above to get started.</p>
                </div>
            @else
                <table class="w-full text-sm text-left">
                    <thead class="bg-gray-50 border-b border-gray-100 text-xs uppercase tracking-wide text-gray-500">
                        <tr>
                            <th class="px-6 py-3 w-10">#</th>
                            <th class="px-6 py-3">Title</th>
                            <th class="px-6 py-3 text-center">Status</th>
                            <th class="px-6 py-3 text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach ($tasks as $index => $task)
                            <tr class="hover:bg-gray-50 transition">

                                {{-- Row number --}}
                                <td class="px-6 py-4 text-gray-400 font-mono">
                                    {{ $index + 1 }}
                                </td>

                                {{-- Title --}}
                                <td
                                    class="px-6 py-4 font-medium
                                           {{ $task->completed ? 'line-through text-gray-400' : 'text-gray-800' }}">
                                    {{ $task->title }}
                                </td>

                                {{-- Status badge --}}
                                <td class="px-6 py-4 text-center">
                                    @if ($task->completed)
                                        <span
                                            class="inline-flex items-center gap-1 rounded-full bg-green-100
                                                     px-2.5 py-0.5 text-xs font-semibold text-green-700">
                                            <svg class="h-3 w-3" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 00-1.414 0L8 12.586 4.707 9.293
                                                         a1 1 0 00-1.414 1.414l4 4a1 1 0 001.414 0l8-8
                                                         a1 1 0 000-1.414z" clip-rule="evenodd" />
                                            </svg>
                                            Completed
                                        </span>
                                    @else
                                        <span
                                            class="inline-flex items-center gap-1 rounded-full bg-amber-100
                                                     px-2.5 py-0.5 text-xs font-semibold text-amber-700">
                                            <svg class="h-3 w-3" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0
                                                         10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0
                                                         101.415-1.415L11 9.586V6z" clip-rule="evenodd" />
                                            </svg>
                                            Pending
                                        </span>
                                    @endif
                                </td>



                                {{-- Toggle switch --}}
                                <td class="px-6 py-4 text-center">
                                    <button wire:click="toggle({{ $task->id }})" role="switch"
                                        aria-checked="{{ $task->completed ? 'true' : 'false' }}"
                                        aria-label="{{ $task->completed ? 'Mark incomplete' : 'Mark complete' }}"
                                        class="relative inline-flex h-6 w-11 shrink-0 cursor-pointer rounded-full border-2
               border-transparent transition-colors duration-200 ease-in-out
               focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2
               {{ $task->completed ? 'bg-indigo-600' : 'bg-gray-200' }}">
                                        <span
                                            class="pointer-events-none inline-block h-5 w-5 rounded-full bg-white shadow
                   ring-0 transition-transform duration-200 ease-in-out
                   {{ $task->completed ? 'translate-x-5' : 'translate-x-0' }}"></span>
                                    </button>
                                </td>


                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>

    </div>
</div>
