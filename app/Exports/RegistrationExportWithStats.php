<?php

namespace App\Exports;

use App\Models\Registration;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class RegistrationExportWithStats implements WithMultipleSheets
{
    protected Builder $query;
    protected array $filters;
    protected string $exportType;

    public function __construct(?Builder $query = null, array $filters = [], string $exportType = 'all')
    {
        $this->query = $query ?? Registration::query();
        $this->filters = $filters;
        $this->exportType = $exportType;
    }

    public function sheets(): array
    {
        $sheets = [];

        // Feuille 1 : Statistiques
        $sheets[] = new StatsSheet($this->query);

        // Feuille 2 : Inscriptions détaillées
        $sheets[] = new RegistrationExport($this->query, $this->filters, $this->exportType);

        return $sheets;
    }
}
