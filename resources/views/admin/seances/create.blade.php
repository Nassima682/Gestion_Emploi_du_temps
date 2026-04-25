<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-black leading-tight">
            {{ __('Planifier une séance') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('error'))
                <div class="mb-4 bg-red-100 border-2 border-red-600 text-red-900 px-4 py-3 rounded relative font-bold" role="alert">
                    <strong class="font-black underline">ALERTE CONFLIT :</strong>
                    <span class="block sm:inline">{{ session('error') }}</span>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border-2 border-black">
                <div class="p-6 text-black">
                    <form action="{{ route('admin.seances.store') }}" method="POST" class="space-y-6">
                        @csrf

                        <!-- Groupe -->
                        <div>
                            <x-input-label for="groupe_id" value="1. Choisir le Groupe" class="font-bold text-black uppercase" />
                            <select id="groupe_id" name="groupe_id" class="mt-1 block w-full rounded-md border-2 border-black p-2 font-bold text-black" required>
                                <option value="" disabled selected>-- Liste des Groupes --</option>
                                @foreach($groupes as $g)
                                    <option value="{{ $g->id }}">{{ $g->code }} ({{ $g->filiere->nom }})</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Formateur -->
                        <div>
                            <x-input-label for="formateur_id" value="2. Choisir le Formateur" class="font-bold text-black uppercase" />
                            <select id="formateur_id" name="formateur_id" class="mt-1 block w-full rounded-md border-2 border-black p-2 font-bold text-black" required>
                                <option value="" disabled selected>-- Liste des Formateurs --</option>
                                @foreach($formateurs as $f)
                                    <option value="{{ $f->id }}">{{ $f->nom }} {{ $f->prenom }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Salle -->
                        <div>
                            <x-input-label for="salle_id" value="3. Choisir la Salle" class="font-bold text-black uppercase" />
                            <select id="salle_id" name="salle_id" class="mt-1 block w-full rounded-md border-2 border-black p-2 font-bold text-black" required>
                                <option value="" disabled selected>-- Liste des Salles --</option>
                                @foreach($salles as $s)
                                    <option value="{{ $s->id }}">{{ $s->code }} ({{ $s->type }})</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="grid grid-cols-2 gap-6">
                            <!-- Jour -->
                            <div>
                                <x-input-label for="jour" value="4. Jour" class="font-bold text-black uppercase" />
                                <select id="jour" name="jour" class="mt-1 block w-full rounded-md border-2 border-black p-2 font-bold text-black" required>
                                    <option value="" disabled selected>-- Jour --</option>
                                    <option value="Lundi">Lundi</option>
                                    <option value="Mardi">Mardi</option>
                                    <option value="Mercredi">Mercredi</option>
                                    <option value="Jeudi">Jeudi</option>
                                    <option value="Vendredi">Vendredi</option>
                                    <option value="Samedi">Samedi</option>
                                </select>
                            </div>

                            <!-- Créneau -->
                            <div>
                                <x-input-label for="creneau" value="5. Créneau" class="font-bold text-black uppercase" />
                                <select id="creneau" name="creneau" class="mt-1 block w-full rounded-md border-2 border-black p-2 font-bold text-black" required>
                                    <option value="" disabled selected>-- Créneau --</option>
                                    <option value="1">S1: 08h30 - 11h00</option>
                                    <option value="2">S2: 11h00 - 13h30</option>
                                    <option value="3">S3: 13h30 - 16h00</option>
                                    <option value="4">S4: 16h00 - 18h30</option>
                                </select>
                            </div>
                        </div>

                        <div class="flex items-center justify-end mt-8 pt-4 border-t-2 border-gray-100">
                            <a href="{{ route('admin.seances.index') }}" class="text-sm font-bold text-black hover:underline" style="margin-right: 60px;">ANNULER</a>
                            <button type="submit" class="px-10 py-3 bg-yellow-400 text-black border-2 border-black rounded-md hover:bg-yellow-500 font-black shadow-lg transition uppercase">
                                Enregistrer la Seance
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
