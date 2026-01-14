<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            My To-Do List
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                <h3>Here are your tasks:</h3>
                <a href="{{ route('tasks.create') }}" class="text-blue-500 underline mb-4 inline-block">
                    + Add New Task
                </a>
                <ul>
                    @foreach ($tasks as $task)
                    <li class="border-b p-2 flex justify-between items-center">
                        <span>{{ $task->name }}</span>

                        <div class="flex items-center gap-2">
                            <a href="{{ route('tasks.edit', $task) }}" class="text-yellow-500 hover:text-yellow-700 font-bold">
                                Edit
                            </a>

                            <form method="POST" action="{{ route('tasks.destroy', $task) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-700 font-bold">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </li>
                    @endforeach
                </ul>

                @if ($tasks->isEmpty())
                <p class="text-gray-500">You have no tasks yet!</p>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>