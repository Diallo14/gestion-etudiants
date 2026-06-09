<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Ajouter un Étudiant
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                <form action="{{ route('etudiants.store') }}" method="POST">
                    @csrf

                    <div class="mb-4">
                        <label class="block text-gray-700">Nom</label>
                        <input type="text" name="nom" value="{{ old('nom') }}"
                               class="w-full border rounded p-2">
                        @error('nom')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700">Prénom</label>
                        <input type="text" name="prenom" value="{{ old('prenom') }}"
                               class="w-full border rounded p-2">
                        @error('prenom')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}"
                               class="w-full border rounded p-2">
                        @error('email')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700">Téléphone</label>
                        <input type="text" name="telephone" value="{{ old('telephone') }}"
                               class="w-full border rounded p-2">
                        @error('telephone')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700">Filière</label>
                        <select name="filiere" class="w-full border rounded p-2">
                            <option value="">-- Choisir une filière --</option>
                            <option value="Informatique">Informatique</option>
                            <option value="Gestion">Gestion</option>
                            <option value="Marketing">Marketing</option>
                            <option value="Droit">Droit</option>
                        </select>
                        @error('filiere')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700">Niveau</label>
                        <select name="niveau" class="w-full border rounded p-2">
                            <option value="">-- Choisir un niveau --</option>
                            <option value="1">Licence 1</option>
                            <option value="2">Licence 2</option>
                            <option value="3">Licence 3</option>
                            <option value="4">Master 1</option>
                            <option value="5">Master 2</option>
                        </select>
                        @error('niveau')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="flex gap-2">
                        <button type="submit"
                                class="bg-blue-500 text-white px-4 py-2 rounded">
                            Enregistrer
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