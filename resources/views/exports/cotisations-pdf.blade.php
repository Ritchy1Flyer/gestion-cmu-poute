<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Export Cotisations - {{ now()->format('d/m/Y') }}</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 10px;
            margin: 0;
            padding: 20px;
            color: #333;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #4472C4;
            padding-bottom: 15px;
        }

        .header h1 {
            color: #4472C4;
            font-size: 24px;
            margin: 0;
            font-weight: bold;
        }

        .header .subtitle {
            color: #666;
            font-size: 12px;
            margin-top: 5px;
        }

        .export-info {
            background-color: #f8f9fa;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
            border-left: 4px solid #4472C4;
        }

        .export-info strong {
            color: #4472C4;
        }

        .table-container {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            font-size: 9px;
        }

        th {
            background-color: #4472C4;
            color: white;
            padding: 8px 4px;
            text-align: center;
            font-weight: bold;
            border: 1px solid #ddd;
        }

        td {
            padding: 6px 4px;
            border: 1px solid #ddd;
            text-align: left;
            vertical-align: middle;
        }

        tr:nth-child(even) {
            background-color: #f8f9fa;
        }

        tr:hover {
            background-color: #e3f2fd;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .badge {
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 8px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .badge-success {
            background-color: #28a745;
            color: white;
        }

        .badge-danger {
            background-color: #dc3545;
            color: white;
        }

        .badge-secondary {
            background-color: #6c757d;
            color: white;
        }

        .montant {
            font-weight: bold;
            color: #28a745;
        }

        .code {
            font-family: 'Courier New', monospace;
            background-color: #f1f3f4;
            padding: 2px 4px;
            border-radius: 3px;
            font-size: 8px;
        }

        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 8px;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }

        .summary {
            background-color: #e3f2fd;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        .summary h3 {
            margin: 0 0 10px 0;
            color: #4472C4;
            font-size: 14px;
        }

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
        }

        .summary-item {
            text-align: center;
        }

        .summary-value {
            font-size: 16px;
            font-weight: bold;
            color: #4472C4;
        }

        .summary-label {
            font-size: 10px;
            color: #666;
        }

        @page {
            margin: 15mm;
        }
    </style>
</head>

<body>
    <div class="header">
        <h1>Export des Cotisations</h1>
        <div class="subtitle">Généré le {{ now()->format('d/m/Y à H:i') }}</div>
    </div>

    <div class="export-info">
        <strong>Informations de l'export :</strong><br>
        Nombre total d'enregistrements : <strong>{{ count($data) }}</strong><br>
        Période d'export : <strong>{{ now()->format('d/m/Y') }}</strong>
    </div>

    @php
        $totalCotisations = collect($data)->where('statut', '!=', 'Aucune cotisation')->count();
        $totalMontant = collect($data)->where('montant', '!=', '—')->sum('montant');
        $adherentsSansCotisation = collect($data)->where('statut', 'Aucune cotisation')->count();
    @endphp

    <div class="summary">
        <h3>Résumé</h3>
        <div class="summary-grid">
            <div class="summary-item">
                <div class="summary-value">{{ $totalCotisations }}</div>
                <div class="summary-label">Cotisations</div>
            </div>
            <div class="summary-item">
                <div class="summary-value">{{ number_format($totalMontant, 0, ',', ' ') }} F</div>
                <div class="summary-label">Montant Total</div>
            </div>
            <div class="summary-item">
                <div class="summary-value">{{ $adherentsSansCotisation }}</div>
                <div class="summary-label">Sans Cotisation</div>
            </div>
        </div>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th style="width: 12%">Nom</th>
                    <th style="width: 12%">Prénom</th>
                    <th style="width: 18%">Email</th>
                    <th style="width: 12%">Code Bénéf.</th>
                    <th style="width: 8%">Carnet</th>
                    <th style="width: 10%">Périodicité</th>
                    <th style="width: 10%">Montant</th>
                    <th style="width: 10%">Date Paiement</th>
                    <th style="width: 8%">Statut</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($data as $row)
                    <tr>
                        <td>{{ $row['nom'] }}</td>
                        <td>{{ $row['prenom'] }}</td>
                        <td style="font-size: 8px;">{{ $row['email'] }}</td>
                        <td class="text-center">
                            <span class="code">{{ $row['code_beneficiaire'] }}</span>
                        </td>
                        <td class="text-center">{{ $row['carnet'] }}</td>
                        <td class="text-center">{{ $row['periodicite'] }}</td>
                        <td class="text-right">
                            @if ($row['montant'] !== '—')
                                <span class="montant">{{ number_format($row['montant'], 0, ',', ' ') }} F</span>
                            @else
                                <span>—</span>
                            @endif
                        </td>
                        <td class="text-center">{{ $row['date_paiement'] }}</td>
                        <td class="text-center">
                            @if ($row['statut'] === 'payé')
                                <span class="badge badge-success">Payé</span>
                            @elseif($row['statut'] === 'expiré')
                                <span class="badge badge-danger">Expiré</span>
                            @else
                                <span class="badge badge-secondary">{{ $row['statut'] }}</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="footer">
        <p>Document généré automatiquement par le système de gestion des cotisations</p>
        <p>Page générée le {{ now()->format('d/m/Y à H:i:s') }}</p>
    </div>
</body>

</html>
