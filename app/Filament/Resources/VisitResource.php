<?php

namespace App\Filament\Resources;

use App\Filament\Resources\VisitResource\Pages;
use App\Models\Beneficiary;
use App\Models\User;
use App\Models\Visit;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class VisitResource extends Resource
{
    protected static ?string $model = Visit::class;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-check';

    protected static ?string $navigationLabel = 'Visits';

    protected static ?string $modelLabel = 'Visit';

    protected static ?string $pluralModelLabel = 'Visits';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Visit Details')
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
                        Forms\Components\DatePicker::make('visit_date')
                            ->label('Visit Date')
                            ->default(now())
                            ->required(),
                        Forms\Components\Select::make('visit_type')
                            ->label('Visit Type')
                            ->options([
                                'home' => 'Home Visit',
                                'church' => 'Church Visit',
                                'hospital' => 'Hospital Visit',
                                'phone' => 'Phone Call',
                                'other' => 'Other',
                            ])
                            ->default('home')
                            ->required(),
                        Forms\Components\Select::make('status')
                            ->label('Status')
                            ->options([
                                'completed' => 'Completed',
                                'pending' => 'Pending',
                                'cancelled' => 'Cancelled',
                            ])
                            ->default('completed')
                            ->required(),
                    ])->columns(2),

                Forms\Components\Section::make('Notes & Follow-up')
                    ->schema([
                        Forms\Components\Textarea::make('notes')
                            ->label('Notes')
                            ->rows(4),
                        Forms\Components\Toggle::make('follow_up_needed')
                            ->label('Follow-up Needed')
                            ->reactive(),
                        Forms\Components\DatePicker::make('follow_up_date')
                            ->label('Follow-up Date')
                            ->visible(fn (Forms\Get $get): bool => (bool) $get('follow_up_needed')),
                    ]),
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
                Tables\Columns\TextColumn::make('visit_date')
                    ->label('Date')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('visit_type')
                    ->label('Type')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'home' => 'info',
                        'church' => 'success',
                        'hospital' => 'danger',
                        'phone' => 'warning',
                        default => 'gray',
                    }),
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
                Tables\Columns\TextColumn::make('follow_up_date')
                    ->label('Follow-up Date')
                    ->date()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Created')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('visit_type')
                    ->label('Visit Type')
                    ->options([
                        'home' => 'Home Visit',
                        'church' => 'Church Visit',
                        'hospital' => 'Hospital Visit',
                        'phone' => 'Phone Call',
                        'other' => 'Other',
                    ]),
                Tables\Filters\SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'completed' => 'Completed',
                        'pending' => 'Pending',
                        'cancelled' => 'Cancelled',
                    ]),
                Tables\Filters\Filter::make('follow_up_needed')
                    ->label('Needs Follow-up')
                    ->query(fn ($query) => $query->where('follow_up_needed', true)),
                Tables\Filters\SelectFilter::make('user_id')
                    ->label('Volunteer')
                    ->relationship('user', 'name'),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('visit_date', 'desc');
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListVisits::route('/'),
            'create' => Pages\CreateVisit::route('/create'),
            'edit' => Pages\EditVisit::route('/{record}/edit'),
        ];
    }
}
