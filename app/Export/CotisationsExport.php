<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class CotisationsExport implements FromArray, WithHeadings, WithStyles, WithColumnWidths, WithTitle, ShouldAutoSize
{
    protected $data;
    protected $title;

    public function __construct(array $data, string $title = 'Export Cotisations')
    {
        $this->data = $data;
        $this->title = $title;
    }

    /**
     * Retourne les données sous forme de tableau
     */
    public function array(): array
    {
        return collect($this->data)->map(function ($item) {
            return [
                $item['nom'],
                $item['prenom'],
                $item['email'],
                $item['code_beneficiaire'],
                $item['carnet'],
                $item['periodicite'],
                $item['montant'] !== '—' ? number_format($item['montant'], 0, ',', ' ') . ' F' : '—',
                $item['date_paiement'],
                $item['type_paiement'],
                $item['statut'],
            ];
        })->toArray();
    }

    /**
     * Définit les en-têtes des colonnes
     */
    public function headings(): array
    {
        return [
            'Nom',
            'Prénom',
            'Email',
            'Code Bénéficiaire',
            'Carnet',
            'Périodicité',
            'Montant',
            'Date Paiement',
            'Type Paiement',
            'Statut'
        ];
    }

    /**
     * Applique les styles au fichier Excel
     */
    public function styles(Worksheet $sheet)
    {
        $lastRow = count($this->data) + 1;
        $lastColumn = 'J';

        return [
            // Style pour les en-têtes
            1 => [
                'font' => [
                    'bold' => true,
                    'color' => ['rgb' => 'FFFFFF'],
                    'size' => 12,
                ],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '4472C4'],
                ],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'vertical' => Alignment::VERTICAL_CENTER,
                ],
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color' => ['rgb' => '000000'],
                    ],
                ],
            ],

            // Style pour toutes les données
            "A2:{$lastColumn}{$lastRow}" => [
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color' => ['rgb' => 'CCCCCC'],
                    ],
                ],
                'alignment' => [
                    'vertical' => Alignment::VERTICAL_CENTER,
                ],
            ],

            // Style pour les colonnes de montant
            "G2:G{$lastRow}" => [
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_RIGHT,
                ],
                'font' => [
                    'bold' => true,
                ],
            ],

            // Style pour les colonnes de statut
            "J2:J{$lastRow}" => [
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                ],
            ],
        ];
    }

    /**
     * Définit la largeur des colonnes
     */
    public function columnWidths(): array
    {
        return [
            'A' => 15, // Nom
            'B' => 15, // Prénom
            'C' => 25, // Email
            'D' => 18, // Code Bénéficiaire
            'E' => 15, // Carnet
            'F' => 15, // Périodicité
            'G' => 15, // Montant
            'H' => 15, // Date Paiement
            'I' => 15, // Type Paiement
            'J' => 15, // Statut
        ];
    }

    /**
     * Définit le titre de la feuille
     */
    public function title(): string
    {
        return $this->title;
    }
}
