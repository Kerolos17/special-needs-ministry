<?php

namespace App\Filament\Widgets;

use App\Models\Visit;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class RecentVisitsWidget extends BaseWidget
{
    protected static ?string $heading = 'Recent Visits';

    protected static ?int $sort = 5;

    protected int | string | array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Visit::query()
                    ->with(['beneficiary', 'user'])
                    ->latest('visit_date')
            )
            ->columns([
                Tables\Columns\TextColumn::make('beneficiary.first_name')
                    ->label('Beneficiary')
                    ->formatStateUsing(fn ($record) => $record->beneficiary->first_name . ' ' . $record->beneficiary->last_name),
                Tables\Columns\TextColumn::make('user.name')
                    ->label('Volunteer'),
                Tables\Columns\TextColumn::make('visit_date')
                    ->label('Date')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('visit_type')
                    ->label('Type')
                    ->badge(),
                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'completed' => 'success',
                        'pending' => 'warning',
                        'cancelled' => 'danger',
                        default => 'gray',
                    }),
                Tables\Columns\IconColumn::make('follow_up_needed')
                    ->label('Follow-up')
                    ->boolean(),
            ])
            ->defaultSort('visit_date', 'desc')
            ->paginated([5]);
    }
}
