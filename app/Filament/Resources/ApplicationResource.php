<?php

namespace App\Filament\Resources;

use App\Enums\ApplicationStatus;
use App\Filament\Resources\ApplicationResource\Pages;
use App\Filament\Resources\ApplicationResource\RelationManagers\StatusLogsRelationManager;
use App\Models\Application;
use App\Models\Platform;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Filament\Infolists;
use Filament\Infolists\Infolist;

class ApplicationResource extends Resource
{
    protected static ?string $model = Application::class;

    protected static ?string $navigationIcon = 'heroicon-o-briefcase';

    protected static ?string $navigationLabel = 'Postulaciones';

    protected static ?string $modelLabel = 'Postulación';

    protected static ?string $pluralModelLabel = 'Postulaciones';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Información del Puesto')
                    ->schema([
                        Forms\Components\TextInput::make('position_title')
                            ->label('Título del Puesto')
                            ->required()
                            ->maxLength(255)
                            ->columnSpan(2)
                            ->placeholder('Ej: Desarrollador Backend Senior'),

                        Forms\Components\TextInput::make('company_name')
                            ->label('Empresa')
                            ->maxLength(255)
                            ->placeholder('Ej: Tech Company S.A.'),

                        Forms\Components\DatePicker::make('application_date')
                            ->label('Fecha de Aplicación')
                            ->required()
                            ->default(now())
                            ->native(false),

                        Forms\Components\Select::make('platform_id')
                            ->label('Plataforma')
                            ->relationship(
                                'platform',
                                'name',
                                fn (Builder $query) => $query->where('user_id', Auth::id())
                            )
                            ->searchable()
                            ->preload()
                            ->createOptionForm([
                                Forms\Components\TextInput::make('name')
                                    ->label('Nombre')
                                    ->required(),
                                Forms\Components\TextInput::make('url')
                                    ->label('URL')
                                    ->url(),
                            ])
                            ->createOptionUsing(function (array $data) {
                                $data['user_id'] = Auth::id();
                                return Platform::create($data)->id;
                            }),

                        Forms\Components\Select::make('status')
                            ->label('Estado')
                            ->options(ApplicationStatus::options())
                            ->default(ApplicationStatus::DRAFT->value)
                            ->required()
                            ->native(false),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Detalles del Trabajo')
                    ->schema([
                        Forms\Components\TextInput::make('job_url')
                            ->label('URL de la Oferta')
                            ->url()
                            ->maxLength(255)
                            ->columnSpanFull()
                            ->placeholder('https://...'),

                        Forms\Components\TextInput::make('salary_offered')
                            ->label('Salario Ofrecido')
                            ->numeric()
                            ->prefix('$')
                            ->placeholder('0.00'),

                        Forms\Components\TextInput::make('currency')
                            ->label('Moneda')
                            ->default('COP')
                            ->maxLength(3)
                            ->placeholder('COP'),

                        Forms\Components\Toggle::make('is_remote')
                            ->label('Trabajo Remoto')
                            ->default(false)
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Contacto')
                    ->schema([
                        Forms\Components\TextInput::make('contact_name')
                            ->label('Nombre del Contacto')
                            ->maxLength(255),

                        Forms\Components\TextInput::make('contact_email')
                            ->label('Email del Contacto')
                            ->email()
                            ->maxLength(255),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Seguimiento')
                    ->schema([
                        Forms\Components\DateTimePicker::make('next_follow_up_at')
                            ->label('Próximo Seguimiento')
                            ->native(false)
                            ->seconds(false)
                            ->helperText('Recibirás un recordatorio por correo en esta fecha.'),

                        Forms\Components\Textarea::make('notes')
                            ->label('Notas')
                            ->rows(4)
                            ->columnSpanFull()
                            ->placeholder('Detalles adicionales, requisitos, proceso de selección, etc.'),
                    ])
                    ->columns(1),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('position_title')
                    ->label('Cargo')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->limit(30),

                Tables\Columns\TextColumn::make('company_name')
                    ->label('Empresa')
                    ->searchable()
                    ->sortable()
                    ->placeholder('—')
                    ->limit(25),

                Tables\Columns\TextColumn::make('application_date')
                    ->label('Fecha')
                    ->date('d/m/Y')
                    ->sortable(),

                Tables\Columns\TextColumn::make('status')
                    ->label('Estado')
                    ->badge()
                    ->formatStateUsing(fn (ApplicationStatus $state) => $state->getLabel())
                    ->color(fn (ApplicationStatus $state) => $state->getColor())
                    ->sortable(),

                Tables\Columns\IconColumn::make('is_remote')
                    ->label('Remoto')
                    ->boolean()
                    ->sortable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('formatted_salary')
                    ->label('Salario')
                    ->placeholder('—')
                    ->toggleable(),

                Tables\Columns\TextColumn::make('platform.name')
                    ->label('Plataforma')
                    ->searchable()
                    ->sortable()
                    ->placeholder('—')
                    ->toggleable(),

                Tables\Columns\TextColumn::make('next_follow_up_at')
                    ->label('Seguimiento')
                    ->dateTime('d/m/Y H:i')
                    ->placeholder('—')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Estado')
                    ->options(ApplicationStatus::options())
                    ->multiple(),

                Tables\Filters\SelectFilter::make('platform_id')
                    ->label('Plataforma')
                    ->relationship('platform', 'name', fn (Builder $query) => $query->where('user_id', Auth::id()))
                    ->searchable()
                    ->preload(),

                Tables\Filters\TernaryFilter::make('is_remote')
                    ->label('Remoto')
                    ->placeholder('Todos')
                    ->trueLabel('Solo remotos')
                    ->falseLabel('Solo presenciales'),

                Tables\Filters\Filter::make('application_date')
                    ->form([
                        Forms\Components\DatePicker::make('applied_from')
                            ->label('Desde')
                            ->native(false),
                        Forms\Components\DatePicker::make('applied_until')
                            ->label('Hasta')
                            ->native(false),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['applied_from'],
                                fn (Builder $query, $date): Builder => $query->whereDate('application_date', '>=', $date),
                            )
                            ->when(
                                $data['applied_until'],
                                fn (Builder $query, $date): Builder => $query->whereDate('application_date', '<=', $date),
                            );
                    })
                    ->indicateUsing(function (array $data): array {
                        $indicators = [];
                        if ($data['applied_from'] ?? null) {
                            $indicators[] = Tables\Filters\Indicator::make('Desde ' . \Carbon\Carbon::parse($data['applied_from'])->format('d/m/Y'))
                                ->removeField('applied_from');
                        }
                        if ($data['applied_until'] ?? null) {
                            $indicators[] = Tables\Filters\Indicator::make('Hasta ' . \Carbon\Carbon::parse($data['applied_until'])->format('d/m/Y'))
                                ->removeField('applied_until');
                        }
                        return $indicators;
                    }),

                Tables\Filters\TrashedFilter::make(),
            ])
            ->actions([
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\ViewAction::make(),
                    Tables\Actions\EditAction::make(),
                    Tables\Actions\Action::make('change_status')
                        ->label('Cambiar Estado')
                        ->icon('heroicon-o-arrow-path')
                        ->form([
                            Forms\Components\Select::make('status')
                                ->label('Nuevo Estado')
                                ->options(ApplicationStatus::options())
                                ->required(),
                            Forms\Components\Textarea::make('note')
                                ->label('Nota (opcional)')
                                ->rows(2),
                        ])
                        ->action(function (Application $record, array $data) {
                            $record->update(['status' => $data['status']]);
                            if (!empty($data['note'])) {
                                $record->statusLogs()->latest('changed_at')->first()->update(['note' => $data['note']]);
                            }
                        })
                        ->successNotificationTitle('Estado actualizado'),
                    Tables\Actions\DeleteAction::make(),
                ]),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    Tables\Actions\RestoreBulkAction::make(),
                    Tables\Actions\ForceDeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('application_date', 'desc')
            ->modifyQueryUsing(fn (Builder $query) => $query->where('user_id', Auth::id()));
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Infolists\Components\Section::make('Información del Puesto')
                    ->schema([
                        Infolists\Components\TextEntry::make('position_title')
                            ->label('Cargo')
                            ->size(Infolists\Components\TextEntry\TextEntrySize::Large)
                            ->weight('bold'),
                        Infolists\Components\TextEntry::make('company_name')
                            ->label('Empresa')
                            ->placeholder('—'),
                        Infolists\Components\TextEntry::make('application_date')
                            ->label('Fecha de Aplicación')
                            ->date('d/m/Y'),
                        Infolists\Components\TextEntry::make('status')
                            ->label('Estado')
                            ->badge()
                            ->formatStateUsing(fn (ApplicationStatus $state) => $state->getLabel())
                            ->color(fn (ApplicationStatus $state) => $state->getColor()),
                        Infolists\Components\TextEntry::make('platform.name')
                            ->label('Plataforma')
                            ->placeholder('—'),
                    ])
                    ->columns(2),

                Infolists\Components\Section::make('Detalles')
                    ->schema([
                        Infolists\Components\TextEntry::make('job_url')
                            ->label('URL de la Oferta')
                            ->url(fn ($record) => $record->job_url)
                            ->openUrlInNewTab()
                            ->placeholder('—')
                            ->columnSpanFull(),
                        Infolists\Components\TextEntry::make('formatted_salary')
                            ->label('Salario Ofrecido')
                            ->placeholder('—'),
                        Infolists\Components\IconEntry::make('is_remote')
                            ->label('Remoto')
                            ->boolean(),
                    ])
                    ->columns(2),

                Infolists\Components\Section::make('Contacto')
                    ->schema([
                        Infolists\Components\TextEntry::make('contact_name')
                            ->label('Nombre')
                            ->placeholder('—'),
                        Infolists\Components\TextEntry::make('contact_email')
                            ->label('Email')
                            ->placeholder('—')
                            ->copyable(),
                    ])
                    ->columns(2)
                    ->visible(fn ($record) => $record->contact_name || $record->contact_email),

                Infolists\Components\Section::make('Seguimiento')
                    ->schema([
                        Infolists\Components\TextEntry::make('next_follow_up_at')
                            ->label('Próximo Seguimiento')
                            ->dateTime('d/m/Y H:i')
                            ->placeholder('Sin seguimiento programado')
                            ->columnSpanFull(),
                        Infolists\Components\TextEntry::make('notes')
                            ->label('Notas')
                            ->markdown()
                            ->placeholder('—')
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            StatusLogsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListApplications::route('/'),
            'create' => Pages\CreateApplication::route('/create'),
            'view' => Pages\ViewApplication::route('/{record}'),
            'edit' => Pages\EditApplication::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->where('user_id', Auth::id())
            ->withoutGlobalScopes([
                \Illuminate\Database\Eloquent\SoftDeletingScope::class,
            ]);
    }
}
