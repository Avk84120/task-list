<x-app-layout>
    <div class="max-w-4xl mx-auto mt-8">
        <h1 class="text-xl font-bold mb-4">My Tasks</h1>

        {{-- Flash Message --}}
        @if(session('success'))
            <div class="bg-green-100 text-green-800 p-2 rounded mb-3">
                {{ session('success') }}
            </div>
        @endif

        {{-- Add Task Form --}}
        <form action="{{ route('tasks.store') }}" method="POST" class="mb-4">
            @csrf
            <div class="flex gap-2">
                <input type="text" name="title" placeholder="Enter your task"
                       class="border rounded p-2 flex-1" required>
                <button type="submit" 
                        class="bg-black text-white px-4 py-2 rounded">
                    Add Task
                </button>
            </div>
        </form>

        {{-- Search Form --}}
        <form action="{{ route('tasks.index') }}" method="GET" class="mb-4">
            <div class="flex gap-2">
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Search tasks..."
                       class="border rounded p-2 flex-3">
                <button type="submit" 
                        class="bg-blue-500 text-white px-4 py-2 rounded">
                    Search
                </button>
                <a href="{{ route('tasks.index') }}" 
                   class="bg-gray-400 text-white px-4 py-2 rounded">
                    Reset
                </a>
            </div>
        </form>

        {{-- Tasks Table --}}
        <div class="overflow-x-auto">
            <table class="min-w-full border border-gray-300 rounded-lg">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="border px-4 py-2 text-left">#</th>
                        <th class="border px-4 py-2 text-left">Task Title</th>
                        <th class="border px-4 py-2 text-left">Created At</th>
                        <th class="border px-4 py-2 text-left">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tasks as $index => $task)
                        <tr>
                            <td class="border px-4 py-2">{{ $index + 1 }}</td>
                            <td class="border px-4 py-2">{{ $task->title }}</td>
                            <td class="border px-4 py-2">{{ $task->created_at->format('d M Y, h:i A') }}</td>
                            <td class="border px-4 py-2">
                                <a href="{{ route('tasks.edit', $task->id) }}" class="text-blue-600">Edit</a>
                                <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" class="inline-block ml-2">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600" onclick="return confirm('Delete this task?')">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center p-4 text-gray-500">No tasks found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
