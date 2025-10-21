<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TodoStream - Event Sourcing Demo</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen py-8">
    <div class="max-w-2xl mx-auto px-4">
        <h1 class="text-3xl font-bold text-gray-800 mb-8">TodoStream</h1>

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <!-- Add Todo Form -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
            <form action="{{ route('todos.store') }}" method="POST" class="flex gap-2">
                @csrf
                <input
                    type="text"
                    name="title"
                    placeholder="Add a new todo..."
                    class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                    required
                >
                <button
                    type="submit"
                    class="px-6 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition"
                >
                    Add
                </button>
            </form>
        </div>

        <!-- Todos List -->
        <div class="space-y-3">
            @forelse($todos as $todo)
                <div class="bg-white rounded-lg shadow-md p-4 flex items-center justify-between">
                    <div class="flex items-center gap-3 flex-1">
                        <div class="flex-1">
                            <p class="text-lg {{ $todo->status->value === 'completed' ? 'line-through text-gray-500' : 'text-gray-800' }}">
                                {{ $todo->title }}
                            </p>
                            <p class="text-sm text-gray-500">
                                Status: <span class="font-medium">{{ ucfirst($todo->status->value) }}</span>
                            </p>
                        </div>
                    </div>

                    <div class="flex gap-2">
                        <!-- Toggle Status -->
                        <form action="{{ route('todos.toggle', $todo->uuid) }}" method="POST">
                            @csrf
                            @if($todo->status->value === 'completed')
                                <button
                                    type="submit"
                                    class="px-4 py-2 bg-yellow-500 text-white rounded-lg hover:bg-yellow-600 transition"
                                >
                                    Reopen
                                </button>
                            @else
                                <button
                                    type="submit"
                                    class="px-4 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600 transition"
                                >
                                    Complete
                                </button>
                            @endif
                        </form>

                        <!-- Delete -->
                        <form action="{{ route('todos.destroy', $todo->uuid) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button
                                type="submit"
                                class="px-4 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600 transition"
                                onclick="return confirm('Are you sure you want to delete this todo?')"
                            >
                                Delete
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="bg-white rounded-lg shadow-md p-8 text-center text-gray-500">
                    No todos yet. Create your first one above!
                </div>
            @endforelse
        </div>

        <div class="mt-6 text-center text-sm text-gray-600">
            <p>Powered by Spatie Event Sourcing</p>
        </div>
    </div>
</body>
</html>
