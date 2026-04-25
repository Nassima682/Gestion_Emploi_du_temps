<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Emploi du temps - Espace Stagiaire</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f3f4f6;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 1100px;
            margin: 0 auto;
            background: #fff;
            padding: 30px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
            border: 1px solid #d1d5db;
        }
        .search-box {
            background-color: #ffffff;
            border: 1px solid #d1d5db;
            padding: 20px;
            margin-bottom: 25px;
        }
        .search-box h3 {
            margin-top: 0;
            color: #333;
            font-size: 16px;
            margin-bottom: 15px;
        }
        .search-box form {
            display: flex;
            gap: 15px;
            align-items: flex-end;
            flex-wrap: wrap;
        }
        .form-group {
            flex: 1;
            display: flex;
            flex-direction: column;
            min-width: 200px;
        }
        .form-group label {
            font-weight: 600;
            margin-bottom: 5px;
            font-size: 13px;
            color: #555;
        }
        .form-group select {
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 2px;
            font-size: 14px;
        }
        .btn-search {
            background-color: #1797a7;
            color: white;
            border: none;
            padding: 10px 25px;
            border-radius: 2px;
            font-weight: 600;
            cursor: pointer;
            height: 38px;
        }
        .btn-search:hover {
            background-color: #137e8c;
        }
        /* Layout precisely matching image */
        .header {
            display: flex;
            border: 1px solid #d1d5db;
            margin-bottom: 20px;
        }
        .header-logo-left {
            width: 200px;
            padding: 20px;
            border-right: 1px solid #d1d5db;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .header-logo-right {
            width: 200px;
            padding: 20px;
            border-left: 1px solid #d1d5db;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .header-title {
            flex: 1;
            padding: 20px;
            text-align: center;
        }
        .header-title h2 {
            margin: 0;
            font-size: 26px;
            color: #333;
        }
        .header-title h3 {
            margin: 10px 0 0 0;
            font-size: 18px;
            font-weight: 400;
            color: #555;
        }
        .info-bar {
            display: flex;
            justify-content: space-around;
            padding: 10px 0;
            font-weight: 700;
            font-size: 15px;
            color: #000;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            border: 1px solid #d1d5db;
        }
        th {
            background-color: #1797a7;
            color: white;
            padding: 12px;
            border: 1px solid #fff;
            font-size: 15px;
        }
        td {
            border: 1px solid #d1d5db;
            height: 55px;
            padding: 5px;
            text-align: center;
        }
        .jour-col {
            background-color: #f0f9ff;
            font-weight: 700;
            width: 18%;
        }
        .cell-occupied {
            background-color: #4b76c8;
            color: white;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
        }
        .cell-empty {
            font-weight: bold;
            font-size: 20px;
        }
        .login-link {
            float: right;
            text-decoration: none;
            color: #4b76c8;
            font-weight: 600;
            font-size: 13px;
        }
        .btn-export {
            background-color: #333;
            color: white;
            padding: 8px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: 600;
            float: right;
            margin-right: 10px;
        }
        @media print {
            .search-box, .login-link, .btn-export {
                display: none !important;
            }
            body {
                padding: 0;
                background-color: white;
            }
            .container {
                box-shadow: none;
                border: none;
                width: 100%;
                max-width: 100%;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <button onclick="window.print()" class="btn-export">🖨️ Exporter en PDF</button>
    <a href="{{ route('login') }}" class="login-link">Espace Administration 🔐</a>
    <div style="clear: both; height: 10px;"></div>

    <div class="search-box">
        <h3>Rechercher un planning :</h3>
        <form action="{{ route('schedule.index') }}" method="GET">
            <div class="form-group">
                <label>Filière :</label>
                <select id="filiere_id" name="filiere_id">
                    <option value="">-- Choisir une filière --</option>
                    @foreach($filieres as $f)
                        <option value="{{ $f->id }}" {{ request('filiere_id') == $f->id ? 'selected' : '' }}>
                            {{ $f->nom }} {{ $f->option ? '- '.$f->option : '' }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label>Groupe :</label>
                <select id="groupe_id" name="groupe_id">
                    <option value="">-- Choisir le groupe --</option>
                </select>
            </div>
            <button type="submit" class="btn-search">Afficher</button>
        </form>
    </div>

    @if($groupe)
    <div class="header">
        <div class="header-logo-left">
            <img src="{{ asset('images/logo2.png') }}" style="max-height: 80px;">
        </div>
        <div class="header-title">
            <h2>مكتب التكوين المهني و إنعاش الشغل</h2>
            <h3>Office de la formation professionnelle et<br>de la promotion du travail</h3>
        </div>
        <div class="header-logo-right">
            <img src="{{ asset('images/logo1.png') }}" style="max-height: 80px;">
        </div>
    </div>

    <div class="info-bar">
        <div>Groupe : {{ $groupe->code }}</div>
        <div>Masse Horaire Hebdomadaire : 30h</div>
        <div>Année de Formation : {{ $groupe->annee }}</div>
    </div>

    <table>
        <thead>
            <tr>
                <th style="background-color: #1797a7;">Jour / Horaire</th>
                <th>08:30 <span style="float:right">11:00</span></th>
                <th style="border-left: 1px solid white;">11:00 <span style="float:right">13:30</span></th>
                <th style="border-left: 1px solid white;">13:30 <span style="float:right">16:00</span></th>
                <th style="border-left: 1px solid white;">16:00 <span style="float:right">18:30</span></th>
            </tr>
        </thead>
        <tbody>
            @foreach($jours as $jour)
            <tr>
                <td class="jour-col">{{ $jour }}</td>
                @for($c=1; $c<=4; $c++)
                    @php $seance = $matrix[$jour][$c] ?? null; @endphp
                    @if($seance)
                    <td class="cell-occupied">
                        FORMATEUR : {{ $seance->formateur->nom }} {{ $seance->formateur->prenom }}<br>
                        SALLE : {{ $seance->salle->code }}
                    </td>
                    @else
                    <td class="cell-empty">&nbsp;</td>
                    @endif
                @endfor
            </tr>
            @endforeach
        </tbody>
    </table>
    @endif
</div>

<script>
    const filieres = @json($filieres);
    const filSelect = document.getElementById('filiere_id');
    const grSelect = document.getElementById('groupe_id');
    const curGr = '{{ request('groupe_id') }}';

    function upd() {
        const id = filSelect.value;
        grSelect.innerHTML = '<option value="">-- Choisir le groupe --</option>';
        const f = filieres.find(x => x.id == id);
        if(f && f.groupes) {
            f.groupes.forEach(g => {
                const o = document.createElement('option');
                o.value = g.id; o.textContent = g.code;
                if(g.id == curGr) o.selected = true;
                grSelect.appendChild(o);
            });
        }
    }
    filSelect.addEventListener('change', upd);
    if(filSelect.value) upd();
</script>

</body>
</html>
