<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rapport de la Mutuelle</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 12px;
            line-height: 1.4;
            color: #333;
            margin: 0;
            padding: 20px;
        }

        .header {
            text-align: center;
            border-bottom: 3px solid #2fb344;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }

        .header h1 {
            color: #2fb344;
            font-size: 24px;
            margin: 0;
            font-weight: bold;
        }

        .header .subtitle {
            color: #666;
            font-size: 14px;
            margin-top: 5px;
        }

        .info-box {
            background-color: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 5px;
            padding: 15px;
            margin-bottom: 20px;
        }

        .stats-grid {
            display: table;
            width: 100%;
            margin-bottom: 30px;
        }

        .stats-row {
            display: table-row;
        }

        .stats-cell {
            display: table-cell;
            width: 50%;
            padding: 10px;
            vertical-align: top;
        }

        .stat-card {
            background: linear-gradient(135deg, #2fb344, #91da9d);
            color: white;
            padding: 20px;
            border-radius: 8px;
            text-align: center;
            margin-bottom: 15px;
        }

        .stat-card h3 {
            margin: 0 0 10px 0;
            font-size: 28px;
            font-weight: bold;
        }

        .stat-card p {
            margin: 0;
            font-size: 14px;
            opacity: 0.9;
        }

        .section {
            margin-bottom: 30px;
        }

        .section h2 {
            color: #2fb344;
            font-size: 18px;
            border-bottom: 2px solid #2fb344;
            padding-bottom: 5px;
            margin-bottom: 15px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        table th {
            background-color: #2fb344;
            color: white;
            padding: 12px 8px;
            text-align: left;
            font-weight: bold;
        }

        table td {
            padding: 10px 8px;
            border-bottom: 1px solid #dee2e6;
        }

        table tr:nth-child(even) {
            background-color: #f8f9fa;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .badge {
            display: inline-block;
            padding: 4px 8px;
            font-size: 10px;
            font-weight: bold;
            border-radius: 3px;
            background-color: #2fb344;
            color: white;
        }

        .footer {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #dee2e6;
            text-align: center;
            color: #666;
            font-size: 10px;
        }

        .page-break {
            page-break-before: always;
        }

        .chart-placeholder {
            background-color: #f8f9fa;
            border: 2px dashed #dee2e6;
            height: 200px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #666;
            font-style: italic;
            margin: 20px 0;
        }
    </style>
</head>

<body>
    <!-- En-tête -->
    <div class="header">
        <h1>RAPPORT DE LA MUTUELLE</h1>
        <div class="subtitle">
            Période du {{ \Carbon\Carbon::parse($dateDebut)->format('d/m/Y') }}
            au {{ \Carbon\Carbon::parse($dateFin)->format('d/m/Y') }}
        </div>
        <div class="subtitle">
            Généré le {{ now()->format('d/m/Y à H:i:s') }}
        </div>
    </div>

    <!-- Informations générales -->
    <div class="info-box">
        <strong>Informations du rapport :</strong><br>
        <strong>Période :</strong> {{ \Carbon\Carbon::parse($dateDebut)->format('d/m/Y') }} -
        {{ \Carbon\Carbon::parse($dateFin)->format('d/m/Y') }}<br>
        <strong>Type de rapport :</strong> Rapport général<br>
        <strong>Généré par :</strong> {{ auth()->user()->nom_complet ?? 'Système' }}
    </div>

    <!-- Statistiques principales -->
    <div class="section">
        <h2>STATISTIQUES PRINCIPALES</h2>
        <div class="stats-grid">
            <div class="stats-row">
                <div class="stats-cell">
                    <div class="stat-card">
                        <h3>{{ number_format($data['totalAdherents']) }}</h3>
                        <p>Nouveaux Adhérents</p>
                    </div>
                </div>
                <div class="stats-cell">
                    <div class="stat-card">
                        <h3>{{ number_format($data['totalBeneficiaires']) }}</h3>
                        <p>Nouveaux Bénéficiaires</p>
                    </div>
                </div>
            </div>
            <div class="stats-row">
                <div class="stats-cell">
                    <div class="stat-card">
                        <h3>{{ number_format($data['totalPrestations']) }}</h3>
                        <p>Total Prestations</p>
                    </div>
                </div>
                <div class="stats-cell">
                    <div class="stat-card">
                        <h3>{{ number_format($data['montantTotalPrestations'], 0, ',', ' ') }} FCFA</h3>
                        <p>Montant Total</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Prestations par type -->
    <div class="section">
        <h2>PRESTATIONS PAR TYPE</h2>
        @if (count($data['prestationsParType']) > 0)
            <table>
                <thead>
                    <tr>
                        <th>Type de Prestation</th>
                        <th class="text-center">Nombre</th>
                        <th class="text-center">Pourcentage</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $prestations = collect($data['prestationsParType'])->filter(function ($item) {
                            return isset($item['type']) && $item['type'] !== null && $item['count'] > 0;
                        });
                        $total = $prestations->sum('count');
                    @endphp
                    @foreach ($data['prestationsParType'] as $prestation)
                        <tr>
                            <td>{{ $prestation['type'] }}</td>
                            <td class="text-center">{{ number_format($prestation['count']) }}</td>
                            <td class="text-center">
                                {{ $total > 0 ? number_format(($prestation['count'] / $total) * 100, 1) : 0 }}%
                            </td>
                        </tr>
                    @endforeach
                    <tr style="font-weight: bold; background-color: #e9ecef;">
                        <td>TOTAL</td>
                        <td class="text-center">{{ number_format($total) }}</td>
                        <td class="text-center">100%</td>
                    </tr>
                </tbody>
            </table>
        @else
            <p style="text-align: center; color: #666; font-style: italic;">
                Aucune prestation trouvée pour cette période.
            </p>
        @endif
    </div>

    <!-- Nouvelle page pour les structures -->
    <div class="page-break"></div>

    <!-- Top structures sanitaires -->
    <div class="section">
        <h2>TOP 10 DES STRUCTURES SANITAIRES</h2>
        @if (count($data['topStructures']) > 0)
            <table>
                <thead>
                    <tr>
                        <th class="text-center">Rang</th>
                        <th>Nom de la Structure</th>
                        <th>Type</th>
                        <th class="text-center">Nb Documents</th>
                        <th class="text-center">Pourcentage</th>
                    </tr>
                </thead>
                <tbody>
                    @php $totalDocs = collect($data['topStructures'])->sum('nombre_documents'); @endphp
                    @foreach ($data['topStructures'] as $index => $structure)
                        <tr>
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td>{{ $structure->nomStructure }}</td>
                            <td>
                                <span class="badge">{{ $structure->typeStructure }}</span>
                            </td>
                            <td class="text-center">{{ $structure->nombre_documents }}</td>
                            <td class="text-center">
                                {{ $totalDocs > 0 ? number_format(($structure->nombre_documents / $totalDocs) * 100, 1) : 0 }}%
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p style="text-align: center; color: #666; font-style: italic;">
                Aucune structure trouvée pour cette période.
            </p>
        @endif
    </div>

    <!-- Statistiques des cotisations -->
    <div class="section">
        <h2>STATISTIQUES DES COTISATIONS</h2>
        <table>
            <thead>
                <tr>
                    <th>Indicateur</th>
                    <th class="text-right">Valeur</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Cotisations Valides</td>
                    <td class="text-right">{{ number_format($data['cotisationsStats']['cotisations_valides'] ?? 0) }}
                    </td>
                </tr>
                <tr>
                    <td>Cotisations Expirées</td>
                    <td class="text-right">{{ number_format($data['cotisationsStats']['cotisations_expirees'] ?? 0) }}
                    </td>
                </tr>
                <tr>
                    <td>Nombre Total de Cotisations</td>
                    <td class="text-right">{{ number_format($data['cotisationsStats']['nombre_cotisations'] ?? 0) }}
                    </td>
                </tr>
                <tr style="font-weight: bold; background-color: #e9ecef;">
                    <td>Montant Total des Cotisations</td>
                    <td class="text-right">
                        {{ number_format($data['cotisationsStats']['total_montant'] ?? 0, 0, ',', ' ') }} FCFA</td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Évolution des adhérents -->
    @if (count($data['evolutionAdherents']) > 0)
        <div class="section">
            <h2>ÉVOLUTION DES ADHÉRENTS</h2>
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th class="text-center">Nombre d'Adhérents</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($data['evolutionAdherents'] as $evolution)
                        <tr>
                            <td>{{ $evolution['date'] }}</td>
                            <td class="text-center">{{ $evolution['count'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    <!-- Évolution des bénéficiaires -->
    @if (count($data['evolutionBeneficiaires']) > 0)
        <div class="section">
            <h2>ÉVOLUTION DES BÉNÉFICIAIRES</h2>
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th class="text-center">Nombre de Bénéficiaires</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($data['evolutionBeneficiaires'] as $evolution)
                        <tr>
                            <td>{{ $evolution['date'] }}</td>
                            <td class="text-center">{{ $evolution['count'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    <!-- Pied de page -->
    <div class="footer">
        <p>
            Ce rapport a été généré automatiquement par le système de gestion de la mutuelle.<br>
            Pour toute question, veuillez contacter l'administration.
        </p>
    </div>
</body>

</html>
