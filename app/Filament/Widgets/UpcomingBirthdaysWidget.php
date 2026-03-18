<?php

namespace App\Filament\Widgets;

use App\Models\Beneficiary;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Support\Carbon;

class UpcomingBirthdaysWidget extends BaseWidget
{
    protected static ?string $heading = 'Upcoming Birthdays (Next 30 Days)';

    protected static ?int $sort = 4;

    protected int | string | array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Beneficiary::query()
                    ->where('status', 'active')
                    ->whereNotNull('date_of_birth')
            )
            ->columns([
                Tables\Columns\TextColumn::make('full_name')
                    ->label('Name')
                    ->searchable(['first_name', 'last_name']),
                Tables\Columns\TextColumn::make('date_of_birth')
                    ->label('Birthday')
                    ->date('M d')
                    ->sortable(),
                Tables\Columns\TextColumn::make('age')
                    ->label('Age'),
                Tables\Columns\TextColumn::make('phone')
                    ->label('Phone'),
                Tables\Columns\TextColumn::make('guardian_phone')
                    ->label('Guardian Phone'),
            ])
            ->defaultSort('date_of_birth')
            ->paginated([5]);
    }
}
