<x-app-layout>
    <style>
        .timetable-card {
            background-color: white;
            border: 1px solid #d1d5db;
            padding: 10px;
        }
        .header-box {
            display: flex;
            border: 1px solid #d1d5db;
            margin-bottom: 20px;
        }
        .header-logo {
            width: 180px;
            padding: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .header-title {
            flex: 1;
            padding: 15px;
            text-align: center;
        }
        .header-title h2 {
            margin: 0;
            font-size: 24px;
            color: #333;
        }
        .header-title h3 {
            margin: 8px 0 0 0;
            font-size: 16px;
            color: #555;
            font-weight: 400;
        }
        .oc-table {
            width: 100%;
            border-collapse: collapse;
            border: 1px solid #d1d5db;
        }
        .oc-table th {
            background-color: #1797a7 !important;
            color: white !important;
            padding: 12px;
            border: 1px solid #fff;
            text-align: center;
        }
        .oc-table td {
            border: 1px solid #d1d5db;
            height: 60px;
            text-align: center;
            vertical-align: middle;
        }
        .day-col {
            background-color: #f0f9ff;
            font-weight: 700;
            width: 150px;
            color: #333;
        }
        .cell-active {
            background-color: #4b76c8 !important;
            color: white !important;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            padding: 5px;
        }
        .cell-none {
            font-weight: bold;
            font-size: 20px;
            color: #333;
        }
        .oc-info {
            display: flex;
            justify-content: space-around;
            padding: 10px 0;
            font-weight: 700;
            color: #000;
            font-size: 14px;
        }
    </style>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Espace Formateur : {{ $formateur->nom }} {{ $formateur->prenom }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            
            <!-- Mon Emploi du Temps -->
            <div class="timetable-card shadow-sm">
                <div class="header-box">
                    <div class="header-logo border-r border-gray-300">
                        <img src="{{ asset('images/logo2.png') }}" style="max-height: 70px;">
                    </div>
                    <div class="header-title">
                        <h2>مكتب التكوين المهني و إنعاش الشغل</h2>
                        <h3>Office de la formation professionnelle et de la promotion du travail</h3>
                    </div>
                    <div class="header-logo border-l border-gray-300">
                        <img src="{{ asset('images/logo1.png') }}" style="max-height: 70px;">
                    </div>
                </div>

                <div class="oc-info">
                    <div>Formateur : {{ $formateur->nom }} {{ $formateur->prenom }}</div>
                    <div>Matricule : {{ $formateur->matricule }}</div>
                    <div>Spécialité : {{ $formateur->specialite }}</div>
                </div>

                <table class="oc-table">
                    <thead>
                        <tr>
                            <th>Jour / Horaire</th>
                            <th>08:30 <span style="float:right">11:00</span></th>
                            <th>11:00 <span style="float:right">13:30</span></th>
                            <th>13:30 <span style="float:right">16:00</span></th>
                            <th>16:00 <span style="float:right">18:30</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($jours as $jour)
                        <tr>
                            <td class="day-col">{{ $jour }}</td>
                            @for ($c = 1; $c <= 4; $c++)
                                @php $seance = $personalMatrix[$jour][$c] ?? null; @endphp
                                @if ($seance)
                                    <td class="cell-active">
                                        {{ $seance->groupe->code }}<br>
                                        SALLE : {{ $seance->salle->code }}
                                    </td>
                                @else
                                    <td class="cell-none">&nbsp;</td>
                                @endif
                            @endfor
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Consultation Groupe -->
            <div class="bg-white p-6 border border-gray-200 shadow-sm">
                <h3 class="text-lg font-bold mb-4 border-b pb-2">Consulter l'emploi du temps d'un groupe</h3>
                <form action="{{ route('formateur.dashboard') }}" method="GET" class="flex gap-4 items-end">
                    <div class="flex-1">
                        <label class="block font-bold text-sm text-gray-700">Filière</label>
                        <select id="filiere_id" name="filiere_id" class="w-full border-gray-300 rounded mt-1 bg-white">
                            <option value="">-- Choisir filière --</option>
                            @foreach($filieres as $f)
                                <option value="{{ $f->id }}" {{ request('filiere_id') == $f->id ? 'selected' : '' }}>
                                    {{ $f->nom }} {{ $f->option ? '- '.$f->option : '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex-1">
                        <label class="block font-bold text-sm text-gray-700">Groupe</label>
                        <select id="groupe_id" name="groupe_id" class="w-full border-gray-300 rounded mt-1 bg-white">
                            <option value="">-- Choisir groupe --</option>
                        </select>
                    </div>
                    <button type="submit" style="background-color: #1797a7; color: white; padding: 10px 25px; border-radius: 4px; font-weight: bold;">
                        AFFICHER
                    </button>
                </form>

                @if($selectedGroupe)
                    <div class="mt-8">
                        <div class="bg-gray-100 p-2 font-bold mb-2 border border-gray-200">Planning Groupe : {{ $selectedGroupe->code }}</div>
                        <table class="oc-table">
                            <thead>
                                <tr>
                                    <th>Jour</th>
                                    <th>S1</th>
                                    <th>S2</th>
                                    <th>S3</th>
                                    <th>S4</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($jours as $jour)
                                <tr>
                                    <td class="day-col">{{ $jour }}</td>
                                    @for($c=1; $c<=4; $c++)
                                        @php $s = $searchMatrix[$jour][$c] ?? null; @endphp
                                        @if($s)
                                            <td class="cell-active">
                                                {{ $s->formateur->nom }}<br>
                                                {{ $s->salle->code }}
                                            </td>
                                        @else
                                            <td class="cell-none">&nbsp;</td>
                                        @endif
                                    @endfor
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <script>
        const filieres = @json($filieres);
        const filSel = document.getElementById('filiere_id');
        const grSel = document.getElementById('groupe_id');
        const curGr = '{{ request('groupe_id') }}';

        function update() {
            const id = filSel.value;
            grSel.innerHTML = '<option value="">-- Choisir groupe --</option>';
            const f = filieres.find(x => x.id == id);
            if(f && f.groupes) {
                f.groupes.forEach(g => {
                    const o = document.createElement('option');
                    o.value = g.id; o.textContent = g.code;
                    if(g.id == curGr) o.selected = true;
                    grSel.appendChild(o);
                });
            }
        }
        filSel.addEventListener('change', update);
        if(filSel.value) update();
    </script>
</x-app-layout>
