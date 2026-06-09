<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Détails de l'Étudiant
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                <table class="w-full border-collapse border border-gray-300">
                    <tr>
                        <td class="border p-2 font-bold bg-gray-100">Nom</td>
                        <td class="border p-2">{{ $etudiant->nom }}</td>
                    </tr>
                    <tr>
                        <td class="border p-2 font-bold bg-gray-100">Prénom</td>
                        <td class="border p-2">{{ $etudiant->prenom }}</td>
                    </tr>
                    <tr>
                        <td class="border p-2 font-bold bg-gray-100">Email</td>
                        <td class="border p-2">{{ $etudiant->email }}</td>
                    </tr>
                    <tr>
                        <td class="border p-2 font-bold bg-gray-100">Téléphone</td>
                        <td class="border p-2">{{ $etudiant->telephone }}</td>
                    </tr>
                    <tr>
                        <td class="border p-2 font-bold bg-gray-100">Filière</td>
                        <td class="border p-2">{{ $etudiant->filiere }}</td>
                    </tr>
                    <tr>
                        <td class="border p-2 font-bold bg-gray-100">Niveau</td>
                        <td class="border p-2">{{ $etudiant->niveau }}</td>
                    </tr>
                    <tr>
                        <td class="border p-2 font-bold bg-gray-100">Créé le</td>
                        <td class="border p-2">{{ $etudiant->created_at->format('d/m/Y') }}</td>
                    </tr>
                </table>

                <div class="flex gap-2 mt-4">
                    <a href="{{ route('etudiants.edit', $etudiant) }}"
                       class="bg-yellow-400 text-white px-4 py-2 rounded">
                        Modifier
                    </a>
                    <a href="{{ route('etudiants.index') }}"
                       class="bg-gray-400 text-white px-4 py-2 rounded">
                        Retour
                    </a>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>