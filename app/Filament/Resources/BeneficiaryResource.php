<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BeneficiaryResource\Pages;
use App\Models\Beneficiary;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Infolists;
use Filament\Infolists\Infolist;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class BeneficiaryResource extends Resource
{
    protected static ?string $model = Beneficiary::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-group';

    protected static ?string $navigationLabel = "\u{0627}\u{0644}\u{0645}\u{0633}\u{062A}\u{0641}\u{064A}\u{062F}\u{064A}\u{0646}";

    protected static ?string $modelLabel = "\u{0645}\u{0633}\u{062A}\u{0641}\u{064A}\u{062F}";

    protected static ?string $pluralModelLabel = "\u{0627}\u{0644}\u{0645}\u{0633}\u{062A}\u{0641}\u{064A}\u{062F}\u{064A}\u{0646}";

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Personal Information')
                    ->schema([
                        Forms\Components\TextInput::make('first_name')
                            ->label('First Name')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('last_name')
                            ->label('Last Name')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\DatePicker::make('date_of_birth')
                            ->label('Date of Birth')
                            ->displayFormat('Y-m-d'),
                        Forms\Components\Select::make('gender')
                            ->label('Gender')
                            ->options([
                                'male' => 'Male',
                                'female' => 'Female',
                            ]),
                        Forms\Components\TextInput::make('phone')
                            ->label('Phone')
                            ->tel()
                            ->maxLength(255),
                        Forms\Components\FileUpload::make('photo')
                            ->label('Photo')
                            ->image()
                            ->directory('beneficiaries'),
                    ])->columns(2),

                Forms\Components\Section::make('Guardian Information')
                    ->schema([
                        Forms\Components\TextInput::make('guardian_name')
                            ->label('Guardian Name')
                            ->maxLength(255),
                        Forms\Components\TextInput::make('guardian_phone')
                            ->label('Guardian Phone')
                            ->tel()
                            ->maxLength(255),
                        Forms\Components\Select::make('guardian_relation')
                            ->label('Relation')
                            ->options([
                                'Father' => 'Father',
                                'Mother' => 'Mother',
                                'Brother' => 'Brother',
                                'Sister' => 'Sister',
                                'Uncle' => 'Uncle',
                                'Other' => 'Other',
                            ]),
                    ])->columns(3),

                Forms\Components\Section::make('Address')
                    ->schema([
                        Forms\Components\Textarea::make('address')
                            ->label('Full Address')
                            ->rows(2),
                        Forms\Components\TextInput::make('area')
                            ->label('Area')
                            ->maxLength(255),
                        Forms\Components\TextInput::make('city')
                            ->label('City')
                            ->maxLength(255),
                    ])->columns(3),

                Forms\Components\Section::make('Disability & Health')
                    ->schema([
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
                            ->searchable(),
                        Forms\Components\Textarea::make('disability_details')
                            ->label('Disability Details')
                            ->rows(3),
                        Forms\Components\Textarea::make('medical_needs')
                            ->label('Medical Needs')
                            ->rows(3),
                        Forms\Components\Textarea::make('family_info')
                            ->label('Family Information')
                            ->rows(3),
                    ])->columns(2),

                Forms\Components\Section::make('Status')
                    ->schema([
                        Forms\Components\Select::make('status')
                            ->label('Status')
                            ->options([
                                'active' => 'Active',
                                'inactive' => 'Inactive',
                                'deceased' => 'Deceased',
                            ])
                            ->default('active')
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
                Tables\Columns\ImageColumn::make('photo')
                    ->label('Photo')
                    ->circular(),
                Tables\Columns\TextColumn::make('full_name')
                    ->label('Full Name')
                    ->searchable(['first_name', 'last_name'])
                    ->sortable(['first_name']),
                Tables\Columns\TextColumn::make('phone')
                    ->label('Phone')
                    ->searchable(),
                Tables\Columns\TextColumn::make('area')
                    ->label('Area')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('disability_type')
                    ->label('Disability Type')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('age')
                    ->label('Age'),
                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'active' => 'success',
                        'inactive' => 'warning',
                        'deceased' => 'danger',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('visits_count')
                    ->label('Visits')
                    ->counts('visits'),
                Tables\Columns\TextColumn::make('guardian_phone')
                    ->label('Guardian Phone')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'active' => 'Active',
                        'inactive' => 'Inactive',
                        'deceased' => 'Deceased',
                    ]),
                Tables\Filters\SelectFilter::make('disability_type')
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
                    ]),
                Tables\Filters\SelectFilter::make('area')
                    ->label('Area')
                    ->options(fn () => Beneficiary::query()->distinct()->pluck('area', 'area')->filter()->toArray()),
                Tables\Filters\SelectFilter::make('gender')
                    ->label('Gender')
                    ->options([
                        'male' => 'Male',
                        'female' => 'Female',
                    ]),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\Action::make('whatsapp')
                    ->label('WhatsApp')
                    ->icon('heroicon-o-chat-bubble-left-right')
                    ->color('success')
                    ->url(fn (Beneficiary $record): ?string => $record->whatsapp_link)
                    ->openUrlInNewTab()
                    ->visible(fn (Beneficiary $record): bool => $record->whatsapp_link !== null),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Infolists\Components\Section::make('Personal Information')
                    ->schema([
                        Infolists\Components\ImageEntry::make('photo')
                            ->label('Photo')
                            ->circular(),
                        Infolists\Components\TextEntry::make('full_name')
                            ->label('Full Name'),
                        Infolists\Components\TextEntry::make('date_of_birth')
                            ->label('Date of Birth')
                            ->date(),
                        Infolists\Components\TextEntry::make('age')
                            ->label('Age'),
                        Infolists\Components\TextEntry::make('gender')
                            ->label('Gender'),
                        Infolists\Components\TextEntry::make('phone')
                            ->label('Phone'),
                    ])->columns(3),

                Infolists\Components\Section::make('Guardian Information')
                    ->schema([
                        Infolists\Components\TextEntry::make('guardian_name')
                            ->label('Guardian Name'),
                        Infolists\Components\TextEntry::make('guardian_phone')
                            ->label('Guardian Phone'),
                        Infolists\Components\TextEntry::make('guardian_relation')
                            ->label('Relation'),
                    ])->columns(3),

                Infolists\Components\Section::make('Address')
                    ->schema([
                        Infolists\Components\TextEntry::make('address')
                            ->label('Address'),
                        Infolists\Components\TextEntry::make('area')
                            ->label('Area'),
                        Infolists\Components\TextEntry::make('city')
                            ->label('City'),
                    ])->columns(3),

                Infolists\Components\Section::make('Disability & Health')
                    ->schema([
                        Infolists\Components\TextEntry::make('disability_type')
                            ->label('Disability Type')
                            ->badge(),
                        Infolists\Components\TextEntry::make('disability_details')
                            ->label('Disability Details'),
                        Infolists\Components\TextEntry::make('medical_needs')
                            ->label('Medical Needs'),
                        Infolists\Components\TextEntry::make('family_info')
                            ->label('Family Information'),
                    ])->columns(2),

                Infolists\Components\Section::make('Status')
                    ->schema([
                        Infolists\Components\TextEntry::make('status')
                            ->label('Status')
                            ->badge()
                            ->color(fn (string $state): string => match ($state) {
                                'active' => 'success',
                                'inactive' => 'warning',
                                'deceased' => 'danger',
                                default => 'gray',
                            }),
                        Infolists\Components\TextEntry::make('notes')
                            ->label('Notes'),
                        Infolists\Components\TextEntry::make('visits_count')
                            ->label('Total Visits')
                            ->state(fn (Beneficiary $record): int => $record->visits()->count()),
                    ])->columns(3),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListBeneficiaries::route('/'),
            'create' => Pages\CreateBeneficiary::route('/create'),
            'view' => Pages\ViewBeneficiary::route('/{record}'),
            'edit' => Pages\EditBeneficiary::route('/{record}/edit'),
        ];
    }
}
