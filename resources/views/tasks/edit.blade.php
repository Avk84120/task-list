<x-app-layout>
    <div class="max-w-2xl mx-auto mt-8">
        <h1 class="text-xl font-bold mb-4">Edit Task</h1>

        <form action="{{ route('tasks.update', $task->id) }}" method="POST">
            @csrf @method('PUT')
            <input type="text" name="title" value="{{ $task->title }}"
                   class="border rounded p-2 w-full" required>
            <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded mt-2" style="background-color:black">Update Task</button>
        </form>
    </div>
</x-app-layout>
