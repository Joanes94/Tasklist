<x-layout>
    <div class="max-w-4xl mx-auto mt-10">
        <h1 class="text-3xl font-bold mb-6 text-gray-800">📋 Mes Tâches</h1>

        {{-- Message de succès --}}
        @if(session('success'))
            <div class="bg-green-100 text-green-800 px-4 py-2 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        {{-- Bouton de création --}}
        <div class="flex justify-end mb-4">
            <a href="{{ route('tasks.create') }}" 
               class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg shadow">
                ➕ Nouvelle tâche
            </a>
        </div>

        {{-- Liste des tâches --}}
        <div class="bg-white shadow rounded-lg overflow-hidden">
            @if($tasks->isEmpty())
                <p class="text-center text-gray-500 py-6">Aucune tâche enregistrée.</p>
            @else
                <table class="w-full text-left border-collapse">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="py-3 px-4">Titre</th>
                            <th class="py-3 px-4">Description</th>
                            <th class="py-3 px-4">Statut</th>
                            <th class="py-3 px-4 text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($tasks as $task)
                            <tr class="border-t">
                                <td class="py-3 px-4 font-semibold">{{ $task->titre }}</td>
                                <td class="py-3 px-4">{{ $task->description }}</td>
                                <td class="py-3 px-4">
                                    <span class="@if($task->statut == 'Terminé') text-green-600 @elseif($task->statut == 'En cours') text-yellow-600 @else text-gray-500 @endif font-semibold">
                                        {{ $task->statut }}
                                    </span>
                                </td>
                                <td class="py-3 px-4 text-center">
                                    @if($task->statut != 'Terminé')
                                        <form action="{{ route('tasks.update', $task) }}" method="POST" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="statut" value="Terminé">
                                            <button class="text-green-600 hover:underline">✅ Terminer</button>
                                        </form>
                                    @endif

                                    <form action="{{ route('tasks.destroy', $task) }}" method="POST" class="inline ml-2">
                                        @csrf
                                        @method('DELETE')
                                        <button class="text-red-600 hover:underline">🗑️ Supprimer</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>
</x-layout>
