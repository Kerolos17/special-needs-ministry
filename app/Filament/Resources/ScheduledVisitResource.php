<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ScheduledVisitResource\Pages;
use App\Models\Beneficiary;
use App\Models\ScheduledVisit;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ScheduledVisitResource extends Resource
{
    protected static ?string $model = ScheduledVisit::class;

    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';

    protected static ?string $navigationLabel = 'Scheduled Visits';

    protected static ?string $modelLabel = 'Scheduled Visit';

    protected static ?string $pluralModelLabel = 'Scheduled Visits';

    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Schedule Details')
                    ->schema([
                        Forms\Components\Select::make('beneficiary_id')
                            ->label('Beneficiary')
                            ->relationship('beneficiary')
                            ->getOptionLabelFromRecordUsing(fn (Beneficiary $record) => "{$record->first_name} {$record->last_name}")
                            ->searchable(['first_name', 'last_name'])
                            ->preload()
                            ->required(),
                        Forms\Components\Select::make('user_id')
                            ->label('Volunteer')
                            ->relationship('user', 'name')
                            ->searchable()
                            ->preload()
                            ->default(fn () => auth()->id())
                            ->required(),
                        Forms\Components\DatePicker::make('scheduled_date')
                            ->label('Scheduled Date')
                            ->required(),
                        Forms\Components\Select::make('recurrence_type')
                            ->label('Recurrence')
                            ->options([
                                'none' => 'One-time',
                                'weekly' => 'Weekly',
                                'biweekly' => 'Bi-weekly',
                                'monthly' => 'Monthly',
                            ])
                            ->default('none')
                            ->required(),
                        Forms\Components\Select::make('status')
                            ->label('Status')
                            ->options([
                                'pending' => 'Pending',
                                'completed' => 'Completed',
                                'cancelled' => 'Cancelled',
                                'missed' => 'Missed',
                            ])
                            ->default('pending')
                            ->required(),
                        Forms\Components\Textarea::make('notes')
                            ->label('Notes')
                            ->rows(3),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('beneficiary.first_name')
                    ->label('Beneficiary')
                    ->formatStateUsing(fn ($record) => $record->beneficiary->first_name . ' ' . $record->beneficiary->last_name)
                    ->searchable(['first_name', 'last_name'])
                    ->sortable(),
                Tables\Columns\TextColumn::make('user.name')
                    ->label('Volunteer')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('scheduled_date')
                    ->label('Scheduled Date')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('recurrence_type')
                    ->label('Recurrence')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'none' => 'gray',
                        'weekly' => 'info',
                        'biweekly' => 'warning',
                        'monthly' => 'success',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'warning',
                        'completed' => 'success',
                        'cancelled' => 'gray',
                        'missed' => 'danger',
                        default => 'gray',
                    }),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'pending' => 'Pending',
                        'completed' => 'Completed',
                        'cancelled' => 'Cancelled',
                        'missed' => 'Missed',
                    ]),
                Tables\Filters\SelectFilter::make('recurrence_type')
                    ->label('Recurrence')
                    ->options([
                        'none' => 'One-time',
                        'weekly' => 'Weekly',
                        'biweekly' => 'Bi-weekly',
                        'monthly' => 'Monthly',
                    ]),
                Tables\Filters\SelectFilter::make('user_id')
                    ->label('Volunteer')
                    ->relationship('user', 'name'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\Action::make('complete')
                    ->label('Mark Complete')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->requiresConfirmation()
                    ->action(fn (ScheduledVisit $record) => $record->update(['status' => 'completed']))
                    ->visible(fn (ScheduledVisit $record): bool => $record->status === 'pending'),
                Tables\Actions\Action::make('miss')
                    ->label('Mark Missed')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->action(fn (ScheduledVisit $record) => $record->update(['status' => 'missed']))
                    ->visible(fn (ScheduledVisit $record): bool => $record->status === 'pending'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('scheduled_date', 'asc');
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListScheduledVisits::route('/'),
            'create' => Pages\CreateScheduledVisit::route('/create'),
            'edit' => Pages\EditScheduledVisit::route('/{record}/edit'),
        ];
    }
}
