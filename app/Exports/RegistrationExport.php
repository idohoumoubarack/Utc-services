<?php

namespace App\Exports;

use App\Models\Registration;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithCustomCsvSettings;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class RegistrationExport implements FromQuery, WithHeadings, WithMapping, WithStyles, WithTitle
{
    protected Builder $query;
    protected array $filters = [];
    protected string $exportType = 'all'; // 'all', 'filtered', 'selected'

    /**
     * Constructeur acceptant une query personnalisée
     */
    public function __construct(?Builder $query = null, array $filters = [], string $exportType = 'all')
    {
        $this->query = $query ?? Registration::query();
        $this->filters = $filters;
        $this->exportType = $exportType;
    }

    /**
     * Retourne la query avec les relations chargées
     */
    public function query(): Builder
    {
        return $this->query
            ->with('program')
            ->orderBy('created_at', 'desc');
    }

    /**
     * Titre de la feuille
     */
    public function title(): string
    {
        return 'Inscriptions UTC-ACADEMY';
    }

    /**
     * En-têtes du tableau
     */
    public function headings(): array
    {
        return [
            'Référence',
            'Date de candidature',
            'Statut',
            'Type de candidat',
            'Prénom',
            'Nom',
            'Email',
            'Téléphone',
            'Formation choisie',
            'Catégorie formation',
            'Niveau d\'expérience',
            'Motivation',
            'Source de découverte',
            'Allergies',
            'Notes médicales',
            'Notes administrateur',
            'Prénom enfant',
            'Nom enfant',
            'Âge enfant',
            'Niveau scolaire enfant',
            'Relation parent',
        ];
    }

    /**
     * Mapping des données pour chaque ligne
     */
    public function map($registration): array
    {
        return [
            $registration->reference,
            $registration->created_at->format('d/m/Y H:i'),
            $registration->status_label,
            $registration->applicant_type === 'parent' ? 'Parent/Tuteur' : 'Candidat direct',
            $registration->first_name,
            $registration->last_name,
            $registration->email,
            $registration->phone,
            $registration->program->title ?? 'N/A',
            $registration->program->category_label ?? 'N/A',
            $this->formatExperienceLevel($registration->experience_level),
            $registration->motivation ?? '—',
            $registration->how_did_you_hear ?? '—',
            $registration->allergies ?? 'Aucune',
            $registration->medical_notes ?? '—',
            $registration->admin_notes ?? '—',
            $registration->child_first_name ?? '—',
            $registration->child_last_name ?? '—',
            $registration->child_age ?? '—',
            $registration->child_school_level ?? '—',
            $this->formatParentRelationship($registration->parent_relationship),
        ];
    }

    /**
     * Styles et mise en forme
     */
    public function styles(Worksheet $sheet)
    {
        // Style de l'en-tête (Charte UTC)
        $sheet->getStyle('A1:U1')->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => '2D3E51'],
                'size' => 11,
                'name' => 'Arial',
            ],
            'fill' => [
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'startColor' => ['rgb' => 'FDD500'],
            ],
            'alignment' => [
                'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                'wrapText' => true,
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['rgb' => '2D3E51'],
                ],
            ],
        ]);

        // Hauteur de l'en-tête
        $sheet->getRowDimension(1)->setRowHeight(30);

        // Auto-width des colonnes
        foreach (range('A', 'U') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        // Colonnes spécifiques plus larges
        $sheet->getColumnDimension('K')->setWidth(40); // Motivation
        $sheet->getColumnDimension('O')->setWidth(30); // Notes médicales
        $sheet->getColumnDimension('P')->setWidth(30); // Notes admin

        // Coloration conditionnelle des statuts
        $lastRow = $sheet->getHighestRow();
        for ($row = 2; $row <= $lastRow; $row++) {
            $status = $sheet->getCell("C{$row}")->getValue();

            $color = match($status) {
                'Acceptée' => 'C6F6D5',      // Vert clair
                'Refusée' => 'FED7D7',       // Rouge clair
                'En attente' => 'E2E8F0',    // Gris clair
                'En examen' => 'BEE3F8',     // Bleu clair
                'Liste d\'attente' => 'FEFCBF', // Jaune clair
                default => 'FFFFFF',
            };

            $sheet->getStyle("C{$row}")->applyFromArray([
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['rgb' => $color],
                ],
            ]);
        }

        // Figer la première ligne (en-tête)
        $sheet->freezePane('A2');

        return [];
    }

    /**
     * Formate le niveau d'expérience
     */
    protected function formatExperienceLevel(?string $level): string
    {
        return match($level) {
            'debutant' => 'Débutant',
            'intermediaire' => 'Intermédiaire',
            'avance' => 'Avancé',
            default => $level ?? '—',
        };
    }

    /**
     * Formate la relation parent
     */
    protected function formatParentRelationship(?string $relationship): string
    {
        return match($relationship) {
            'pere' => 'Père',
            'mere' => 'Mère',
            'tuteur' => 'Tuteur légal',
            'autre' => 'Autre',
            default => $relationship ?? '—',
        };
    }
}
