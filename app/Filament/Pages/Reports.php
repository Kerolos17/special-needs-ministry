<?php

namespace App\Filament\Pages;

use App\Models\Beneficiary;
use App\Models\CriticalCase;
use App\Models\Visit;
use Filament\Forms;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Pages\Page;
use Illuminate\Support\Carbon;

class Reports extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-chart-bar';

    protected static ?string $navigationLabel = 'Reports';

    protected static ?int $navigationSort = 8;

    protected static string $view = 'filament.pages.reports';

    public ?string $date_from = null;

    public ?string $date_to = null;

    public ?string $area = null;

    public ?string $disability_type = null;

    public function mount(): void
    {
        $this->date_from = now()->subMonths(3)->format('Y-m-d');
        $this->date_to = now()->format('Y-m-d');
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Report Filters')
                    ->schema([
                        Forms\Components\DatePicker::make('date_from')
                            ->label('From Date')
                            ->default(now()->subMonths(3)),
                        Forms\Components\DatePicker::make('date_to')
                            ->label('To Date')
                            ->default(now()),
                        Forms\Components\Select::make('area')
                            ->label('Area')
                            ->options(fn () => Beneficiary::query()->distinct()->pluck('area', 'area')->filter()->toArray())
                            ->placeholder('All Areas'),
                        Forms\Components\Select::make('disability_type')
                            ->label('Disability Type')
                            ->options([
                                'Physical' => 'Physical',
                                'Visual' => 'Visual',
                                'Hearing' => 'Hearing',
                                'Intellectual' => 'Intellectual',
                                'Autism' => 'Autism',
                                'Down Syndrome' => 'Down Syndrome',
                                'Cerebral Palsy' => 'Cerebral Palsy',
                                'Other' => 'Other',
                            ])
                            ->placeholder('All Types'),
                    ])->columns(4),
            ]);
    }

    public function getReportData(): array
    {
        $from = $this->date_from ? Carbon::parse($this->date_from) : now()->subMonths(3);
        $to = $this->date_to ? Carbon::parse($this->date_to) : now();

        $beneficiaryQuery = Beneficiary::where('status', 'active');
        if ($this->area) {
            $beneficiaryQuery->where('area', $this->area);
        }
        if ($this->disability_type) {
            $beneficiaryQuery->where('disability_type', $this->disability_type);
        }

        $visitQuery = Visit::whereBetween('visit_date', [$from, $to]);

        return [
            'total_beneficiaries' => $beneficiaryQuery->count(),
            'total_visits' => $visitQuery->count(),
            'visits_by_type' => $visitQuery->selectRaw('visit_type, count(*) as count')
                ->groupBy('visit_type')
                ->pluck('count', 'visit_type')
                ->toArray(),
            'visits_by_volunteer' => $visitQuery->with('user')
                ->get()
                ->groupBy('user.name')
                ->map->count()
                ->toArray(),
            'beneficiaries_by_area' => Beneficiary::where('status', 'active')
                ->selectRaw('area, count(*) as count')
                ->groupBy('area')
                ->pluck('count', 'area')
                ->toArray(),
            'beneficiaries_by_disability' => Beneficiary::where('status', 'active')
                ->selectRaw('disability_type, count(*) as count')
                ->groupBy('disability_type')
                ->pluck('count', 'disability_type')
                ->toArray(),
            'open_cases' => CriticalCase::whereIn('status', ['open', 'in_progress'])->count(),
            'resolved_cases' => CriticalCase::where('status', 'resolved')
                ->whereBetween('resolved_at', [$from, $to])
                ->count(),
            'visits_needing_followup' => Visit::where('follow_up_needed', true)
                ->where('status', 'completed')
                ->whereBetween('visit_date', [$from, $to])
                ->count(),
        ];
    }
}
