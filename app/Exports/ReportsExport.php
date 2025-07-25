<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use Illuminate\Support\Collection;

class ReportsExport implements WithMultipleSheets
{
    protected $data;
    protected $dateDebut;
    protected $dateFin;

    public function __construct($data, $dateDebut, $dateFin)
    {
        $this->data = $data;
        $this->dateDebut = $dateDebut;
        $this->dateFin = $dateFin;
    }

    public function sheets(): array
    {
        return [
            new StatistiquesGeneralesSheet($this->data, $this->dateDebut, $this->dateFin),
            new AdherentsSheet($this->data['evolutionAdherents'] ?? []),
            new BeneficiairesSheet($this->data['evolutionBeneficiaires'] ?? []),
            new PrestationsSheet($this->data['prestationsParType'] ?? []),
            new StructuresSheet($this->data['topStructures'] ?? []),
            new CotisationsSheet($this->data['cotisationsStats'] ?? [])
        ];
    }
}

class StatistiquesGeneralesSheet implements FromCollection, WithHeadings, WithStyles, WithTitle
{
    protected $data;
    protected $dateDebut;
    protected $dateFin;

    public function __construct($data, $dateDebut, $dateFin)
    {
        $this->data = $data;
        $this->dateDebut = $dateDebut;
        $this->dateFin = $dateFin;
    }

    public function collection()
    {
        return collect([
            ['Période du rapport', $this->dateDebut . ' au ' . $this->dateFin],
            ['Date de génération', now()->format('d/m/Y H:i:s')],
            ['', ''],
            ['STATISTIQUES GÉNÉRALES', ''],
            ['Total Adhérents', $this->data['totalAdherents'] ?? 0],
            ['Total Bénéficiaires', $this->data['totalBeneficiaires'] ?? 0],
            ['Total Prestations', $this->data['totalPrestations'] ?? 0],
            ['Montant Total Prestations (FCFA)', number_format($this->data['montantTotalPrestations'] ?? 0, 0, ',', ' ')],
            ['', ''],
            ['COTISATIONS', ''],
            ['Cotisations Valides', $this->data['cotisationsStats']['cotisations_valides'] ?? 0],
            ['Cotisations Expirées', $this->data['cotisationsStats']['cotisations_expirees'] ?? 0],
            ['Montant Total Cotisations (FCFA)', number_format($this->data['cotisationsStats']['total_montant'] ?? 0, 0, ',', ' ')],
        ]);
    }

    public function headings(): array
    {
        return ['Indicateur', 'Valeur'];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => ['bold' => true, 'size' => 14],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'color' => ['rgb' => '206bc4']],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER]
            ],
            4 => ['font' => ['bold' => true, 'size' => 12]],
            10 => ['font' => ['bold' => true, 'size' => 12]],
            'A:B' => [
                'borders' => [
                    'allBorders' => ['borderStyle' => Border::BORDER_THIN]
                ]
            ]
        ];
    }

    public function title(): string
    {
        return 'Statistiques Générales';
    }
}

class AdherentsSheet implements FromCollection, WithHeadings, WithStyles, WithTitle
{
    protected $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function collection()
    {
        return collect($this->data)->map(function ($item) {
            return [
                'date' => $item['date'],
                'nombre' => $item['count']
            ];
        });
    }

    public function headings(): array
    {
        return ['Date', 'Nombre d\'Adhérents'];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => ['bold' => true],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'color' => ['rgb' => '206bc4']],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER]
            ]
        ];
    }

    public function title(): string
    {
        return 'Évolution Adhérents';
    }
}

class BeneficiairesSheet implements FromCollection, WithHeadings, WithStyles, WithTitle
{
    protected $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function collection()
    {
        return collect($this->data)->map(function ($item) {
            return [
                'date' => $item['date'],
                'nombre' => $item['count']
            ];
        });
    }

    public function headings(): array
    {
        return ['Date', 'Nombre de Bénéficiaires'];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => ['bold' => true],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'color' => ['rgb' => '10b981']],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER]
            ]
        ];
    }

    public function title(): string
    {
        return 'Évolution Bénéficiaires';
    }
}

class PrestationsSheet implements FromCollection, WithHeadings, WithStyles, WithTitle
{
    protected $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function collection()
    {
        $total = collect($this->data)->sum('count');

        return collect($this->data)->map(function ($item) use ($total) {
            return [
                'type' => $item['type'],
                'nombre' => $item['count'],
                'pourcentage' => $total > 0 ? round(($item['count'] / $total) * 100, 2) . '%' : '0%'
            ];
        });
    }

    public function headings(): array
    {
        return ['Type de Prestation', 'Nombre', 'Pourcentage'];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => ['bold' => true],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'color' => ['rgb' => 'fab005']],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER]
            ]
        ];
    }

    public function title(): string
    {
        return 'Prestations par Type';
    }
}

class StructuresSheet implements FromCollection, WithHeadings, WithStyles, WithTitle
{
    protected $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function collection()
    {
        $total = collect($this->data)->sum('nombre_documents');

        return collect($this->data)->map(function ($item, $index) use ($total) {
            return [
                'rang' => $index + 1,
                'nom' => $item->nomStructure ?? '',
                'type' => $item->typeStructure ?? '',
                'documents' => $item->nombre_documents ?? 0,
                'pourcentage' => $total > 0 ? round(($item->nombre_documents / $total) * 100, 2) . '%' : '0%'
            ];
        });
    }

    public function headings(): array
    {
        return ['Rang', 'Nom Structure', 'Type', 'Nb Documents', 'Pourcentage'];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => ['bold' => true],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'color' => ['rgb' => '79a6dc']],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER]
            ]
        ];
    }

    public function title(): string
    {
        return 'Top Structures';
    }
}

class CotisationsSheet implements FromCollection, WithHeadings, WithStyles, WithTitle
{
    protected $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function collection()
    {
        return collect([
            ['Cotisations Valides', $this->data['cotisations_valides'] ?? 0],
            ['Cotisations Expirées', $this->data['cotisations_expirees'] ?? 0],
            ['Nombre Total Cotisations', $this->data['nombre_cotisations'] ?? 0],
            ['Montant Total (FCFA)', number_format($this->data['total_montant'] ?? 0, 0, ',', ' ')],
        ]);
    }

    public function headings(): array
    {
        return ['Type', 'Valeur'];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => ['bold' => true],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'color' => ['rgb' => 'e74c3c']],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER]
            ]
        ];
    }

    public function title(): string
    {
        return 'Statistiques Cotisations';
    }
}
