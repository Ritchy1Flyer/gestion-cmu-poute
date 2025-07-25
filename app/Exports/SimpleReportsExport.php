<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;

class SimpleReportsExport implements FromArray, WithHeadings, WithStyles, WithTitle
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

    public function array(): array
    {
        $exportData = [];

        // Informations générales
        $exportData[] = ['RAPPORT DE LA MUTUELLE', ''];
        $exportData[] = ['Période', $this->dateDebut . ' au ' . $this->dateFin];
        $exportData[] = ['Date de génération', now()->format('d/m/Y H:i:s')];
        $exportData[] = ['', ''];

        // Statistiques principales
        $exportData[] = ['STATISTIQUES PRINCIPALES', ''];
        $exportData[] = ['Total Adhérents', $this->data['totalAdherents'] ?? 0];
        $exportData[] = ['Total Bénéficiaires', $this->data['totalBeneficiaires'] ?? 0];
        $exportData[] = ['Total Prestations', $this->data['totalPrestations'] ?? 0];
        $exportData[] = ['Montant Total (FCFA)', number_format($this->data['montantTotalPrestations'] ?? 0, 0, ',', ' ')];
        $exportData[] = ['', ''];

        // Prestations par type
        $exportData[] = ['PRESTATIONS PAR TYPE', '', ''];
        $exportData[] = ['Type', 'Nombre', 'Pourcentage'];

        $prestations = $this->data['prestationsParType'] ?? [];
        $total = collect($prestations)->sum('count');

        foreach ($prestations as $prestation) {
            $pourcentage = $total > 0 ? round(($prestation['count'] / $total) * 100, 2) : 0;
            $exportData[] = [
                $prestation['type'] ?? '',
                $prestation['count'] ?? 0,
                $pourcentage . '%'
            ];
        }

        $exportData[] = ['', ''];

        // Top structures
        $exportData[] = ['TOP STRUCTURES SANITAIRES', '', '', '', ''];
        $exportData[] = ['Rang', 'Nom', 'Type', 'Documents', 'Pourcentage'];

        $structures = $this->data['topStructures'] ?? [];
        $totalDocs = collect($structures)->sum('nombre_documents');

        foreach ($structures as $index => $structure) {
            $pourcentage = $totalDocs > 0 ? round((is_object($structure) ? $structure->nombre_documents : $structure['nombre_documents']) / $totalDocs * 100, 2) : 0;
            $exportData[] = [
                $index + 1,
                is_object($structure) ? $structure->nomStructure : $structure['nomStructure'],
                is_object($structure) ? $structure->typeStructure : $structure['typeStructure'],
                is_object($structure) ? $structure->nombre_documents : $structure['nombre_documents'],
                $pourcentage . '%'
            ];
        }

        return $exportData;
    }

    public function headings(): array
    {
        return ['Indicateur', 'Valeur', 'Extra1', 'Extra2', 'Extra3'];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => ['bold' => true, 'size' => 16],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '206bc4']
                ],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER]
            ],
            5 => ['font' => ['bold' => true, 'size' => 12]],
            11 => ['font' => ['bold' => true, 'size' => 12]],
        ];
    }

    public function title(): string
    {
        return 'Rapport Mutuelle';
    }
}
