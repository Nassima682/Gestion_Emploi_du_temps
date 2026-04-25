<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tableau de bord Administrateur') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
                <!-- Card 1 -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 flex flex-col items-center">
                    <div class="text-3xl font-bold text-indigo-600 mb-2">{{ $stats['groupes'] }}</div>
                    <div class="text-sm text-gray-500 uppercase tracking-widest font-semibold">Groupes</div>
                </div>
                <!-- Card 2 -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 flex flex-col items-center">
                    <div class="text-3xl font-bold text-teal-600 mb-2">{{ $stats['formateurs'] }}</div>
                    <div class="text-sm text-gray-500 uppercase tracking-widest font-semibold">Formateurs</div>
                </div>
                <!-- Card 3 -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 flex flex-col items-center">
                    <div class="text-3xl font-bold text-orange-600 mb-2">{{ $stats['salles'] }}</div>
                    <div class="text-sm text-gray-500 uppercase tracking-widest font-semibold">Salles</div>
                </div>
                <!-- Card 4 -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 flex flex-col items-center">
                    <div class="text-3xl font-bold text-rose-600 mb-2">{{ $stats['seances'] }}</div>
                    <div class="text-sm text-gray-500 uppercase tracking-widest font-semibold">Séances</div>
                </div>
            </div>

            <!-- Liens d'action -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-bold mb-4">Actions Rapides</h3>
                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="{{ route('admin.seances.index') }}" class="px-4 py-2 bg-yellow-400 text-black border-2 border-black rounded-md hover:bg-yellow-500 font-bold transition text-center uppercase">
                        Gérer les Séances (Liste)
                    </a>
                    <a href="{{ route('admin.seances.create') }}" class="px-4 py-2 bg-yellow-400 text-black border-2 border-black rounded-md hover:bg-yellow-500 font-bold transition text-center uppercase">
                        Planifier une Nouvelle Séance
                    </a>
                    <a href="{{ route('schedule.index') }}" target="_blank" class="px-4 py-2 bg-yellow-400 text-black border-2 border-black rounded-md hover:bg-yellow-500 font-bold transition text-center uppercase">
                        Afficher l'emploi du temps
                    </a>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
