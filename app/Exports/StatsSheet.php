<?php

namespace App\Exports;

use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromView;
use Illuminate\Contracts\View\View;

class StatsSheet implements FromView
{
    protected Builder $query;

    public function __construct(Builder $query)
    {
        $this->query = $query;
    }

    public function view(): View
    {
        $registrations = $this->query->with('program')->get();

        $stats = [
            'total' => $registrations->count(),
            'by_status' => $registrations->groupBy('status')->map->count(),
            'by_program' => $registrations->groupBy(fn($r) => $r->program->title ?? 'N/A')->map->count(),
            'by_type' => $registrations->groupBy('applicant_type')->map->count(),
            'by_experience' => $registrations->groupBy('experience_level')->map->count(),
            'this_month' => $registrations->where('created_at', '>=', now()->startOfMonth())->count(),
        ];

        return view('exports.stats-sheet', compact('stats'));
    }
}
