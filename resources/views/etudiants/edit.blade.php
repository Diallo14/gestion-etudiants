<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Modifier l'Étudiant
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                <form action="{{ route('etudiants.update', $etudiant) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label class="block text-gray-700">Nom</label>
                        <input type="text" name="nom" value="{{ $etudiant->nom }}"
                               class="w-full border rounded p-2">
                        @error('nom')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700">Prénom</label>
                        <input type="text" name="prenom" value="{{ $etudiant->prenom }}"
                               class="w-full border rounded p-2">
                        @error('prenom')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700">Email</label>
                        <input type="email" name="email" value="{{ $etudiant->email }}"
                               class="w-full border rounded p-2">
                        @error('email')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700">Téléphone</label>
                        <input type="text" name="telephone" value="{{ $etudiant->telephone }}"
                               class="w-full border rounded p-2">
                        @error('telephone')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700">Filière</label>
                        <select name="filiere" class="w-full border rounded p-2">
                            <option value="">-- Choisir une filière --</option>
                            <option value="Informatique" {{ $etudiant->filiere == 'Informatique' ? 'selected' : '' }}>Informatique</option>
                            <option value="Gestion" {{ $etudiant->filiere == 'Gestion' ? 'selected' : '' }}>Gestion</option>
                            <option value="Marketing" {{ $etudiant->filiere == 'Marketing' ? 'selected' : '' }}>Marketing</option>
                            <option value="Droit" {{ $etudiant->filiere == 'Droit' ? 'selected' : '' }}>Droit</option>
                        </select>
                        @error('filiere')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700">Niveau</label>
                        <select name="niveau" class="w-full border rounded p-2">
                            <option value="">-- Choisir un niveau --</option>
                            <option value="1" {{ $etudiant->niveau == 1 ? 'selected' : '' }}>Licence 1</option>
                            <option value="2" {{ $etudiant->niveau == 2 ? 'selected' : '' }}>Licence 2</option>
                            <option value="3" {{ $etudiant->niveau == 3 ? 'selected' : '' }}>Licence 3</option>
                            <option value="4" {{ $etudiant->niveau == 4 ? 'selected' : '' }}>Master 1</option>
                            <option value="5" {{ $etudiant->niveau == 5 ? 'selected' : '' }}>Master 2</option>
                        </select>
                        @error('niveau')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="flex gap-2">
                        <button type="submit"
                                class="bg-blue-500 text-white px-4 py-2 rounded">
                            Mettre à jour
                        </button>
                        <a href="{{ route('etudiants.index') }}"
                           class="bg-gray-400 text-white px-4 py-2 rounded">
                            Annuler
                        </a>
                    </div>

                </form>

            </div>
        </div>
    </div>
</x-app-layout>