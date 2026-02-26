<?php

namespace App\Filament\Resources\ApplicationResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use App\Enums\ApplicationStatus;

class StatusLogsRelationManager extends RelationManager
{
    protected static string $relationship = 'statusLogs';

    protected static ?string $title = 'Historial de Estados';

    protected static ?string $recordTitleAttribute = 'new_status';

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('new_status')
            ->columns([
                Tables\Columns\TextColumn::make('changed_at')
                    ->label('Fecha')
                    ->dateTime('d/m/Y H:i:s')
                    ->sortable(),

                Tables\Columns\TextColumn::make('old_status')
                    ->label('Estado Anterior')
                    ->formatStateUsing(function ($state) {
                        if (!$state) return '—';
                        try {
                            return ApplicationStatus::from($state)->getLabel();
                        } catch (\Exception $e) {
                            return $state;
                        }
                    })
                    ->badge()
                    ->color(function ($state) {
                        if (!$state) return 'gray';
                        try {
                            return ApplicationStatus::from($state)->getColor();
                        } catch (\Exception $e) {
                            return 'gray';
                        }
                    }),

                Tables\Columns\TextColumn::make('new_status')
                    ->label('Nuevo Estado')
                    ->formatStateUsing(function ($state) {
                        try {
                            return ApplicationStatus::from($state)->getLabel();
                        } catch (\Exception $e) {
                            return $state;
                        }
                    })
                    ->badge()
                    ->color(function ($state) {
                        try {
                            return ApplicationStatus::from($state)->getColor();
                        } catch (\Exception $e) {
                            return 'gray';
                        }
                    }),

                Tables\Columns\TextColumn::make('changedBy.name')
                    ->label('Modificado por')
                    ->placeholder('Sistema'),

                Tables\Columns\TextColumn::make('note')
                    ->label('Nota')
                    ->placeholder('—')
                    ->limit(50)
                    ->toggleable(),
            ])
            ->defaultSort('changed_at', 'desc')
            ->heading('Historial de Cambios de Estado')
            ->description('Timeline completo de todos los cambios de estado de esta postulación');
    }
}
