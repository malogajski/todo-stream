<div class="min-h-screen bg-gradient-to-br from-blue-50 to-indigo-100 py-8">
    <div class="max-w-5xl mx-auto px-4">
        <!-- Header -->
        <div class="text-center mb-8">
            <div class="flex items-center justify-center gap-3 mb-2">
                <svg class="w-10 h-10 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                </svg>
                <h1 class="text-4xl font-bold text-gray-800">TodoStream</h1>
            </div>
            <p class="text-gray-600">Event Sourcing Demo with Laravel & Spatie</p>
            <div class="mt-2 text-sm text-gray-500">
                Total Events in Store: <span class="font-bold text-indigo-600">{{ $eventCount }}</span>
                @if($timeTravel)
                    <span class="ml-4 px-3 py-1 bg-red-600 text-white text-xs font-bold rounded-full inline-flex items-center gap-1">
                        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path>
                        </svg>
                        TIME TRAVEL ACTIVE
                    </span>
                @endif
                <br>
                <span class="text-xs text-gray-400">DEBUG: timeTravel={{ $timeTravel ? 'TRUE' : 'FALSE' }}, currentEventStep={{ $currentEventStep ?? 'NULL' }}, totalEvents={{ $totalEvents }}</span>
            </div>
        </div>

        <!-- Time Travel Active Banner -->
        @if($timeTravel)
            <div class="mb-4 bg-gradient-to-r from-indigo-600 to-purple-600 text-white px-6 py-4 rounded-lg shadow-lg">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                        <div>
                            <p class="font-bold text-lg">Viewing Historical Snapshot</p>
                            <p class="text-sm text-indigo-100 mt-1">
                                You're viewing the app state at event #{{ $currentEventStep }} of {{ $totalEvents }}. All modifications are disabled.
                            </p>
                        </div>
                    </div>
                    <button
                        wire:click="disableTimeTravel"
                        class="px-6 py-3 bg-white text-indigo-600 rounded-lg hover:bg-gray-100 transition font-bold whitespace-nowrap ml-4 inline-flex items-center gap-2"
                    >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 11V7a4 4 0 118 0m-4 8v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2z"></path>
                        </svg>
                        Exit & Return to Live
                    </button>
                </div>
            </div>
        @endif

        <!-- Flash Messages -->
        @if (session()->has('success'))
            <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg animate-fade-in flex items-center gap-2">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if (session()->has('error'))
            <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg animate-fade-in flex items-center gap-2">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                </svg>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg">
                @foreach ($errors->all() as $error)
                    <p class="flex items-center gap-2">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                        </svg>
                        {{ $error }}
                    </p>
                @endforeach
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Main Content -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Add Todo Form -->
                <div class="bg-white rounded-xl shadow-lg p-6 {{ $timeTravel ? 'opacity-50' : '' }}">
                    <h2 class="text-xl font-semibold text-gray-800 mb-4 flex items-center gap-2">
                        <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                        Add New Todo
                    </h2>
                    @if($timeTravel)
                        <div class="mb-3 p-4 bg-red-50 border-l-4 border-red-500 rounded text-sm flex items-start gap-3">
                            <svg class="w-5 h-5 text-red-600 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"></path>
                            </svg>
                            <div>
                                <p class="font-semibold text-red-800">READ-ONLY Mode</p>
                                <p class="text-red-700 mt-1">You're viewing a snapshot from the past. Exit Time Travel to create new todos.</p>
                            </div>
                        </div>
                    @endif
                    <form wire:submit.prevent="{{ $timeTravel ? '' : 'addTodo' }}" class="flex gap-3 {{ $timeTravel ? 'pointer-events-none' : '' }}">
                        <input
                            type="text"
                            wire:model="title"
                            placeholder="What needs to be done?"
                            class="flex-1 px-4 py-3 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent {{ $timeTravel ? 'bg-gray-100 border-gray-200 cursor-not-allowed' : 'border-gray-300 bg-white' }}"
                            @if($timeTravel) disabled readonly @endif
                        >
                        <button
                            type="submit"
                            class="px-6 py-3 rounded-lg transition font-medium {{ $timeTravel ? 'bg-gray-300 text-gray-500 cursor-not-allowed pointer-events-none' : 'bg-indigo-600 text-white hover:bg-indigo-700' }}"
                            @if($timeTravel) disabled @endif
                        >
                            Add Todo
                        </button>
                    </form>
                    <p class="text-xs text-gray-500 mt-2 flex items-center gap-1">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                        </svg>
                        Maximum 3 todos per IP per hour (unlimited on localhost)
                    </p>
                </div>

                <!-- Todos List -->
                <div class="bg-white rounded-xl shadow-lg p-6 {{ $timeTravel ? 'ring-4 ring-indigo-300' : '' }}">
                    @if($timeTravel)
                        <div class="mb-4 p-3 bg-indigo-50 border-l-4 border-indigo-500 rounded">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <svg class="w-5 h-5 text-indigo-600" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path>
                                    </svg>
                                    <span class="text-sm font-semibold text-indigo-800">Historical Snapshot</span>
                                </div>
                                <span class="px-3 py-1 bg-indigo-600 text-white text-xs rounded-full font-medium">
                                    Event {{ $currentEventStep }}/{{ $totalEvents }}
                                </span>
                            </div>
                        </div>
                    @endif
                    <div class="flex justify-between items-center mb-4">
                        <h2 class="text-xl font-semibold text-gray-800 flex items-center gap-2">
                            <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                            </svg>
                            Your Todos ({{ $todos->count() }})
                        </h2>
                    </div>

                    @if($todos->count() === 0)
                        <div class="text-center py-12 text-gray-400">
                            <svg class="w-16 h-16 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                            </svg>
                            <p class="text-lg">No todos yet!</p>
                            <p class="text-sm">Create your first one above</p>
                        </div>
                    @else
                        <div class="space-y-3">
                            @foreach($todos as $todo)
                                <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition {{ $todo->status->value === 'completed' ? 'bg-gray-50' : 'bg-white' }}">
                                    <div class="flex items-start justify-between gap-4">
                                        <div class="flex-1">
                                            <div class="flex items-center gap-3">
                                                <p class="text-lg {{ $todo->status->value === 'completed' ? 'line-through text-gray-500' : 'text-gray-800 font-medium' }}">
                                                    {{ $todo->title }}
                                                </p>
                                                @if($todo->status->value === 'deleted')
                                                    <span class="px-2 py-1 bg-red-100 text-red-700 text-xs rounded-full inline-flex items-center gap-1">
                                                        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                                            <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                                        </svg>
                                                        Deleted
                                                    </span>
                                                @elseif($todo->status->value === 'completed')
                                                    <span class="px-2 py-1 bg-green-100 text-green-700 text-xs rounded-full inline-flex items-center gap-1">
                                                        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                                        </svg>
                                                        Completed
                                                    </span>
                                                @else
                                                    <span class="px-2 py-1 bg-blue-100 text-blue-700 text-xs rounded-full inline-flex items-center gap-1">
                                                        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path>
                                                        </svg>
                                                        Pending
                                                    </span>
                                                @endif
                                            </div>
                                            <div class="flex items-center gap-4 mt-2 text-xs text-gray-500">
                                                <span class="inline-flex items-center gap-1">
                                                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M4.083 9h1.946c.089-1.546.383-2.97.837-4.118A6.004 6.004 0 004.083 9zM10 2a8 8 0 100 16 8 8 0 000-16zm0 2c-.076 0-.232.032-.465.262-.238.234-.497.623-.737 1.182-.389.907-.673 2.142-.766 3.556h3.936c-.093-1.414-.377-2.649-.766-3.556-.24-.56-.5-.948-.737-1.182C10.232 4.032 10.076 4 10 4zm3.971 5c-.089-1.546-.383-2.97-.837-4.118A6.004 6.004 0 0115.917 9h-1.946zm-2.003 2H8.032c.093 1.414.377 2.649.766 3.556.24.56.5.948.737 1.182.233.23.389.262.465.262.076 0 .232-.032.465-.262.238-.234.498-.623.737-1.182.389-.907.673-2.142.766-3.556zm1.166 4.118c.454-1.147.748-2.572.837-4.118h1.946a6.004 6.004 0 01-2.783 4.118zm-6.268 0C6.412 13.97 6.118 12.546 6.03 11H4.083a6.004 6.004 0 002.783 4.118z" clip-rule="evenodd"></path>
                                                    </svg>
                                                    IP: {{ $todo->ip }}
                                                </span>
                                                <span class="inline-flex items-center gap-1">
                                                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"></path>
                                                    </svg>
                                                    {{ $todo->created_at->diffForHumans() }}
                                                </span>
                                                <button
                                                    wire:click="showEventHistory('{{ $todo->uuid }}')"
                                                    class="text-indigo-600 hover:text-indigo-800 font-medium inline-flex items-center gap-1"
                                                >
                                                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                                        <path d="M9 4.804A7.968 7.968 0 005.5 4c-1.255 0-2.443.29-3.5.804v10A7.969 7.969 0 015.5 14c1.669 0 3.218.51 4.5 1.385A7.962 7.962 0 0114.5 14c1.255 0 2.443.29 3.5.804v-10A7.968 7.968 0 0014.5 4c-1.255 0-2.443.29-3.5.804V12a1 1 0 11-2 0V4.804z"></path>
                                                    </svg>
                                                    Event History
                                                </button>
                                            </div>
                                        </div>

                                        <div class="flex gap-2">
                                            @if($todo->status->value === 'deleted')
                                                <button
                                                    wire:click="restoreTodo('{{ $todo->uuid }}')"
                                                    class="px-4 py-2 rounded-lg transition text-sm inline-flex items-center gap-2 {{ $timeTravel ? 'bg-gray-300 text-gray-500 cursor-not-allowed pointer-events-none' : 'bg-blue-500 text-white hover:bg-blue-600' }}"
                                                    @if($timeTravel) disabled @endif
                                                >
                                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M4 2a1 1 0 011 1v2.101a7.002 7.002 0 0111.601 2.566 1 1 0 11-1.885.666A5.002 5.002 0 005.999 7H9a1 1 0 010 2H4a1 1 0 01-1-1V3a1 1 0 011-1zm.008 9.057a1 1 0 011.276.61A5.002 5.002 0 0014.001 13H11a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0v-2.101a7.002 7.002 0 01-11.601-2.566 1 1 0 01.61-1.276z" clip-rule="evenodd"></path>
                                                    </svg>
                                                    Restore
                                                </button>
                                            @elseif($todo->status->value === 'completed')
                                                <button
                                                    wire:click="toggleStatus('{{ $todo->uuid }}')"
                                                    class="px-4 py-2 rounded-lg transition text-sm inline-flex items-center gap-2 {{ $timeTravel ? 'bg-gray-300 text-gray-500 cursor-not-allowed pointer-events-none' : 'bg-yellow-500 text-white hover:bg-yellow-600' }}"
                                                    @if($timeTravel) disabled @endif
                                                >
                                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M7.707 3.293a1 1 0 010 1.414L5.414 7H11a7 7 0 017 7v2a1 1 0 11-2 0v-2a5 5 0 00-5-5H5.414l2.293 2.293a1 1 0 11-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                                    </svg>
                                                    Reopen
                                                </button>
                                            @else
                                                <button
                                                    wire:click="toggleStatus('{{ $todo->uuid }}')"
                                                    class="px-4 py-2 rounded-lg transition text-sm inline-flex items-center gap-2 {{ $timeTravel ? 'bg-gray-300 text-gray-500 cursor-not-allowed pointer-events-none' : 'bg-green-500 text-white hover:bg-green-600' }}"
                                                    @if($timeTravel) disabled @endif
                                                >
                                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                                    </svg>
                                                    Complete
                                                </button>
                                            @endif

                                            @if($todo->status->value !== 'deleted')
                                                <button
                                                    wire:click="deleteTodo('{{ $todo->uuid }}')"
                                                    onclick="return confirm('Are you sure?')"
                                                    class="px-4 py-2 rounded-lg transition text-sm inline-flex items-center gap-2 {{ $timeTravel ? 'bg-gray-300 text-gray-500 cursor-not-allowed pointer-events-none' : 'bg-red-500 text-white hover:bg-red-600' }}"
                                                    @if($timeTravel) disabled @endif
                                                >
                                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                                    </svg>
                                                    Delete
                                                </button>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            <!-- Sidebar - Event Sourcing Controls -->
            <div class="space-y-6">
                <!-- Event Sourcing Actions -->
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5 text-indigo-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M4 2a1 1 0 011 1v2.101a7.002 7.002 0 0111.601 2.566 1 1 0 11-1.885.666A5.002 5.002 0 005.999 7H9a1 1 0 010 2H4a1 1 0 01-1-1V3a1 1 0 011-1zm.008 9.057a1 1 0 011.276.61A5.002 5.002 0 0014.001 13H11a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0v-2.101a7.002 7.002 0 01-11.601-2.566 1 1 0 01.61-1.276z" clip-rule="evenodd"></path>
                        </svg>
                        Event Sourcing
                    </h3>

                    <div class="space-y-3">
                        <button
                            wire:click="enableTimeTravel"
                            class="w-full px-4 py-3 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition font-medium inline-flex items-center justify-center gap-2"
                        >
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path>
                            </svg>
                            Time Travel Mode
                        </button>
                        <p class="text-xs text-gray-600">View read-only snapshots of past states</p>

                        <button
                            wire:click="replayEvents"
                            class="w-full px-4 py-3 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition font-medium inline-flex items-center justify-center gap-2"
                        >
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M4 2a1 1 0 011 1v2.101a7.002 7.002 0 0111.601 2.566 1 1 0 11-1.885.666A5.002 5.002 0 005.999 7H9a1 1 0 010 2H4a1 1 0 01-1-1V3a1 1 0 011-1zm.008 9.057a1 1 0 011.276.61A5.002 5.002 0 0014.001 13H11a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0v-2.101a7.002 7.002 0 01-11.601-2.566 1 1 0 01.61-1.276z" clip-rule="evenodd"></path>
                            </svg>
                            Replay All Events
                        </button>
                        <p class="text-xs text-gray-600">Rebuild projection from event store</p>

                        <button
                            wire:click="clearProjection"
                            onclick="return confirm('This will clear all todos from the read model. Use Replay to restore.')"
                            class="w-full px-4 py-3 bg-orange-600 text-white rounded-lg hover:bg-orange-700 transition font-medium inline-flex items-center justify-center gap-2"
                        >
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                            </svg>
                            Clear Projection
                        </button>
                        <p class="text-xs text-gray-600">Clear read model (todos table)</p>
                    </div>
                </div>

                <!-- Info Panel -->
                <div class="bg-gradient-to-br from-indigo-600 to-purple-600 rounded-xl shadow-lg p-6 text-white">
                    <h3 class="text-lg font-semibold mb-3 flex items-center gap-2">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M11 3a1 1 0 10-2 0v1a1 1 0 102 0V3zM15.657 5.757a1 1 0 00-1.414-1.414l-.707.707a1 1 0 001.414 1.414l.707-.707zM18 10a1 1 0 01-1 1h-1a1 1 0 110-2h1a1 1 0 011 1zM5.05 6.464A1 1 0 106.464 5.05l-.707-.707a1 1 0 00-1.414 1.414l.707.707zM5 10a1 1 0 01-1 1H3a1 1 0 110-2h1a1 1 0 011 1zM8 16v-1h4v1a2 2 0 11-4 0zM12 14c.015-.34.208-.646.477-.859a4 4 0 10-4.954 0c.27.213.462.519.476.859h4.002z"></path>
                        </svg>
                        Event Sourcing Demo
                    </h3>
                    <ul class="space-y-2 text-sm">
                        <li class="flex items-center gap-2">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                            </svg>
                            All actions stored as events
                        </li>
                        <li class="flex items-center gap-2">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                            </svg>
                            Complete audit trail
                        </li>
                        <li class="flex items-center gap-2">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                            </svg>
                            Time Travel snapshots
                        </li>
                        <li class="flex items-center gap-2">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                            </svg>
                            Replay events anytime
                        </li>
                        <li class="flex items-center gap-2">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                            </svg>
                            Read-only history
                        </li>
                        <li class="flex items-center gap-2">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                            </svg>
                            CQRS pattern
                        </li>
                    </ul>
                </div>

                <!-- Stats -->
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5 text-gray-600" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M2 11a1 1 0 011-1h2a1 1 0 011 1v5a1 1 0 01-1 1H3a1 1 0 01-1-1v-5zM8 7a1 1 0 011-1h2a1 1 0 011 1v9a1 1 0 01-1 1H9a1 1 0 01-1-1V7zM14 4a1 1 0 011-1h2a1 1 0 011 1v12a1 1 0 01-1 1h-2a1 1 0 01-1-1V4z"></path>
                        </svg>
                        Statistics
                    </h3>
                    <div class="space-y-3">
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">Total Events:</span>
                            <span class="font-bold text-indigo-600">{{ $eventCount }}</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">Active Todos:</span>
                            <span class="font-bold text-green-600">{{ $todos->count() }}</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">Your IP:</span>
                            <span class="font-mono text-xs text-gray-700">{{ request()->ip() }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Event History Modal -->
        @if($showEvents && $selectedTodoEvents)
            <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
                <div class="bg-white rounded-xl shadow-2xl max-w-3xl w-full max-h-[80vh] overflow-hidden">
                    <div class="p-6 border-b border-gray-200 flex justify-between items-center">
                        <h3 class="text-xl font-bold text-gray-800 flex items-center gap-2">
                            <svg class="w-6 h-6 text-indigo-600" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9 4.804A7.968 7.968 0 005.5 4c-1.255 0-2.443.29-3.5.804v10A7.969 7.969 0 015.5 14c1.669 0 3.218.51 4.5 1.385A7.962 7.962 0 0114.5 14c1.255 0 2.443.29 3.5.804v-10A7.968 7.968 0 0014.5 4c-1.255 0-2.443.29-3.5.804V12a1 1 0 11-2 0V4.804z"></path>
                            </svg>
                            Event History
                        </h3>
                        <button
                            wire:click="hideEventHistory"
                            class="text-gray-500 hover:text-gray-700 text-2xl"
                        >
                            ×
                        </button>
                    </div>

                    <div class="p-6 overflow-y-auto max-h-96">
                        @if($selectedTodoEvents->count() === 0)
                            <p class="text-gray-500 text-center py-8">No events found</p>
                        @else
                            <div class="space-y-4">
                                @foreach($selectedTodoEvents as $event)
                                    <div class="border-l-4 border-indigo-500 pl-4 py-2 bg-gray-50 rounded">
                                        <div class="flex justify-between items-start">
                                            <div>
                                                <p class="font-semibold text-gray-800">
                                                    {{ class_basename($event->event_class) }}
                                                </p>
                                                <p class="text-xs text-gray-500 mt-1">
                                                    Event ID: {{ $event->id }}
                                                </p>
                                                @if($event->event_properties)
                                                    <pre class="text-xs mt-2 bg-gray-100 p-2 rounded overflow-x-auto">{{ json_encode($event->event_properties, JSON_PRETTY_PRINT) }}</pre>
                                                @endif
                                            </div>
                                            <span class="text-xs text-gray-500 whitespace-nowrap">
                                                {{ $event->created_at }}
                                            </span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <div class="p-6 border-t border-gray-200 bg-gray-50">
                        <button
                            wire:click="hideEventHistory"
                            class="w-full px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition"
                        >
                            Close
                        </button>
                    </div>
                </div>
            </div>
        @endif

        <!-- Time Travel Modal -->
        @if($showTimeTravel)
            <div class="fixed inset-0 bg-black bg-opacity-75 flex items-center justify-center z-50 p-2 sm:p-4">
                <div class="bg-white rounded-xl shadow-2xl max-w-4xl w-full max-h-[95vh] flex flex-col">
                    <!-- Header - Fixed -->
                    <div class="p-4 sm:p-6 border-b border-gray-200 bg-gradient-to-r from-indigo-600 to-purple-600 text-white flex-shrink-0">
                        <div class="flex justify-between items-center">
                            <div class="flex items-center gap-3">
                                <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path>
                                </svg>
                                <div>
                                    <h3 class="text-xl sm:text-2xl font-bold">Time Travel Mode</h3>
                                    <p class="text-xs sm:text-sm text-indigo-100 mt-1">Navigate through your event history</p>
                                </div>
                            </div>
                            <button
                                wire:click="applyTimeTravel"
                                class="text-white hover:text-gray-200 text-3xl font-bold leading-none"
                            >
                                ×
                            </button>
                        </div>
                    </div>

                    <!-- Scrollable Content -->
                    <div class="overflow-y-auto flex-1 p-4 sm:p-8">
                        <!-- Current Event Info -->
                        @if($currentEvent)
                            <div class="mb-4 sm:mb-6 p-3 sm:p-4 bg-indigo-50 border-l-4 border-indigo-500 rounded">
                                <div class="flex flex-col sm:flex-row sm:justify-between sm:items-start gap-2">
                                    <div class="flex-1">
                                        <p class="text-base sm:text-lg font-semibold text-gray-800">
                                            {{ class_basename($currentEvent->event_class) }}
                                        </p>
                                        <p class="text-xs sm:text-sm text-gray-600 mt-1">
                                            Event #{{ $currentEvent->id }} • {{ $currentEvent->created_at }}
                                        </p>
                                    </div>
                                    <span class="px-3 py-1 bg-indigo-600 text-white text-xs sm:text-sm rounded-full font-medium whitespace-nowrap self-start">
                                        Step {{ $currentEventStep }} / {{ $totalEvents }}
                                    </span>
                                </div>
                            </div>
                        @endif

                        <!-- Slider Controls -->
                        <div class="space-y-4 sm:space-y-6">
                            <!-- Main Slider -->
                            <div class="space-y-2 sm:space-y-3">
                                <label class="block text-xs sm:text-sm font-medium text-gray-700">
                                    Event Timeline
                                </label>
                                <input
                                    type="range"
                                    wire:model.live="currentEventStep"
                                    min="0"
                                    max="{{ $totalEvents }}"
                                    step="1"
                                    class="w-full h-3 bg-gray-200 rounded-lg appearance-none cursor-pointer slider"
                                    style="accent-color: #4F46E5;"
                                >
                                <div class="flex justify-between text-xs text-gray-500">
                                    <span class="hidden sm:inline">Start (0)</span>
                                    <span class="sm:hidden">0</span>
                                    <span class="font-medium">{{ $currentEventStep }}</span>
                                    <span class="hidden sm:inline">End ({{ $totalEvents }})</span>
                                    <span class="sm:hidden">{{ $totalEvents }}</span>
                                </div>
                            </div>

                            <!-- Step Controls -->
                            <div class="grid grid-cols-2 gap-2 sm:gap-3">
                                <button
                                    wire:click="stepBackward"
                                    @if($currentEventStep <= 0) disabled @endif
                                    class="px-3 sm:px-6 py-2 sm:py-3 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition text-sm font-medium disabled:opacity-50 disabled:cursor-not-allowed inline-flex items-center justify-center gap-2"
                                >
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                    </svg>
                                    <span class="hidden sm:inline">Previous Event</span>
                                    <span class="sm:hidden">Prev</span>
                                </button>
                                <button
                                    wire:click="stepForward"
                                    @if($currentEventStep >= $totalEvents) disabled @endif
                                    class="px-3 sm:px-6 py-2 sm:py-3 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition text-sm font-medium disabled:opacity-50 disabled:cursor-not-allowed inline-flex items-center justify-center gap-2"
                                >
                                    <span class="hidden sm:inline">Next Event</span>
                                    <span class="sm:hidden">Next</span>
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                                    </svg>
                                </button>
                            </div>

                            <!-- Quick Jump Buttons -->
                            <div class="pt-3 sm:pt-4 border-t border-gray-200">
                                <label class="block text-xs sm:text-sm font-medium text-gray-700 mb-2 sm:mb-3">
                                    Quick Jump
                                </label>
                                <div class="grid grid-cols-4 gap-1.5 sm:gap-2">
                                    <button
                                        wire:click="$set('currentEventStep', 0)"
                                        class="px-2 sm:px-3 py-1.5 sm:py-2 bg-blue-100 text-blue-700 rounded-lg hover:bg-blue-200 transition text-xs sm:text-sm font-medium"
                                    >
                                        Start
                                    </button>
                                    <button
                                        wire:click="$set('currentEventStep', {{ floor($totalEvents / 3) }})"
                                        class="px-2 sm:px-3 py-1.5 sm:py-2 bg-blue-100 text-blue-700 rounded-lg hover:bg-blue-200 transition text-xs sm:text-sm font-medium"
                                    >
                                        1/3
                                    </button>
                                    <button
                                        wire:click="$set('currentEventStep', {{ floor($totalEvents * 2 / 3) }})"
                                        class="px-2 sm:px-3 py-1.5 sm:py-2 bg-blue-100 text-blue-700 rounded-lg hover:bg-blue-200 transition text-xs sm:text-sm font-medium"
                                    >
                                        2/3
                                    </button>
                                    <button
                                        wire:click="$set('currentEventStep', {{ $totalEvents }})"
                                        class="px-2 sm:px-3 py-1.5 sm:py-2 bg-blue-100 text-blue-700 rounded-lg hover:bg-blue-200 transition text-xs sm:text-sm font-medium"
                                    >
                                        End
                                    </button>
                                </div>
                            </div>

                            <!-- Info Box -->
                            <div class="mt-4 sm:mt-6 space-y-3">
                                <div class="p-3 sm:p-4 bg-blue-50 border-l-4 border-blue-500 rounded">
                                    <div class="flex items-start">
                                        <svg class="w-4 h-4 sm:w-5 sm:h-5 text-blue-600 mt-0.5 mr-2 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                                        </svg>
                                        <div class="flex-1">
                                            <p class="text-xs sm:text-sm font-semibold text-blue-800">Snapshot View</p>
                                            <p class="text-xs text-blue-700 mt-1">
                                                Viewing state after event #{{ $currentEventStep }} of {{ $totalEvents }}.
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                <div class="p-3 sm:p-4 bg-orange-50 border-l-4 border-orange-500 rounded">
                                    <div class="flex items-start">
                                        <svg class="w-4 h-4 sm:w-5 sm:h-5 text-orange-600 mt-0.5 mr-2 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"></path>
                                        </svg>
                                        <div class="flex-1">
                                            <p class="text-xs sm:text-sm font-semibold text-orange-800">Read-Only Historical Snapshot</p>
                                            <p class="text-xs text-orange-700 mt-1">
                                                All create/update/delete actions are disabled. You must return to present to make changes.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Footer - Fixed -->
                    <div class="p-4 sm:p-6 border-t border-gray-200 bg-gray-50 flex-shrink-0">
                        <!-- Info about Audit Mode -->
                        <div class="mb-4 p-3 bg-blue-50 border-l-4 border-blue-500 rounded">
                            <p class="text-xs sm:text-sm font-semibold text-blue-800 flex items-center gap-2">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9 4.804A7.968 7.968 0 005.5 4c-1.255 0-2.443.29-3.5.804v10A7.969 7.969 0 015.5 14c1.669 0 3.218.51 4.5 1.385A7.962 7.962 0 0114.5 14c1.255 0 2.443.29 3.5.804v-10A7.968 7.968 0 0014.5 4c-1.255 0-2.443.29-3.5.804V12a1 1 0 11-2 0V4.804z"></path>
                                </svg>
                                Select Historical Point
                            </p>
                            <p class="text-xs text-blue-700 mt-1">
                                Choose an event to view the application state at that moment. Click "View Snapshot" to see it.
                            </p>
                        </div>

                        <!-- View Snapshot Button -->
                        <button
                            wire:click="applyTimeTravel"
                            class="w-full px-4 sm:px-6 py-3 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition text-sm sm:text-base font-medium inline-flex items-center justify-center gap-2"
                        >
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                            <span class="hidden sm:inline">View Snapshot at Event #{{ $currentEventStep }}</span>
                            <span class="sm:hidden">View Snapshot</span>
                        </button>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
