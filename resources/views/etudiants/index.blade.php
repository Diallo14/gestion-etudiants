<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Liste des Étudiants
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                {{-- Message de succès --}}
                @if(session('success'))
                    <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
                        {{ session('success') }}
                    </div>
                @endif

                {{-- Bouton ajouter --}}
                <a href="{{ route('etudiants.create') }}"
                   class="bg-blue-500 text-white px-4 py-2 rounded mb-4 inline-block">
                    + Ajouter un étudiant
                </a>

                {{-- Tableau --}}
                <table class="w-full mt-4 border-collapse border border-gray-300">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="border p-2">Nom</th>
                            <th class="border p-2">Prénom</th>
                            <th class="border p-2">Email</th>
                            <th class="border p-2">Filière</th>
                            <th class="border p-2">Niveau</th>
                            <th class="border p-2">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($etudiants as $etudiant)
                        <tr>
                            <td class="border p-2">{{ $etudiant->nom }}</td>
                            <td class="border p-2">{{ $etudiant->prenom }}</td>
                            <td class="border p-2">{{ $etudiant->email }}</td>
                            <td class="border p-2">{{ $etudiant->filiere }}</td>
                            <td class="border p-2">{{ $etudiant->niveau }}</td>
                            <td class="border p-2">
                                <a href="{{ route('etudiants.show', $etudiant) }}"
                                   class="bg-blue-400 text-white px-2 py-1 rounded text-sm">Voir</a>
                                <a href="{{ route('etudiants.edit', $etudiant) }}"
                                   class="bg-yellow-400 text-white px-2 py-1 rounded text-sm">Modifier</a>
                                <form action="{{ route('etudiants.destroy', $etudiant) }}"
                                      method="POST" style="display:inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="bg-red-500 text-white px-2 py-1 rounded text-sm">
                                        Supprimer
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="border p-2 text-center text-gray-500">
                                    Aucun étudiant trouvé
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

            </div>
        </div>
    </div>
</x-app-layout>