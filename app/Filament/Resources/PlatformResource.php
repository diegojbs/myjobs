<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PlatformResource\Pages;
use App\Models\Platform;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class PlatformResource extends Resource
{
    protected static ?string $model = Platform::class;

    protected static ?string $navigationIcon = 'heroicon-o-globe-alt';

    protected static ?string $navigationLabel = 'Plataformas';

    protected static ?string $modelLabel = 'Plataforma';

    protected static ?string $pluralModelLabel = 'Plataformas';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Información de la Plataforma')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->label('Nombre de la Plataforma')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('Ej: LinkedIn, Indeed, Computrabajo'),

                        Forms\Components\TextInput::make('url')
                            ->label('URL')
                            ->url()
                            ->maxLength(255)
                            ->placeholder('https://...'),

                        Forms\Components\TextInput::make('platform_username')
                            ->label('Usuario de la Plataforma')
                            ->maxLength(255),

                        Forms\Components\TextInput::make('platform_password')
                            ->label('Contraseña de la Plataforma')
                            ->password()
                            ->revealable()
                            ->dehydrateStateUsing(fn ($state) => $state)
                            ->helperText('La contraseña se guardará encriptada de forma segura.'),

                        Forms\Components\Textarea::make('notes')
                            ->label('Notas')
                            ->rows(3)
                            ->columnSpanFull(),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Plataforma')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('url')
                    ->label('URL')
                    ->searchable()
                    ->url(fn ($record) => $record->url)
                    ->openUrlInNewTab()
                    ->placeholder('—'),

                Tables\Columns\TextColumn::make('platform_username')
                    ->label('Usuario')
                    ->searchable()
                    ->placeholder('—'),

                Tables\Columns\TextColumn::make('masked_password')
                    ->label('Contraseña')
                    ->placeholder('Sin contraseña')
                    ->toggleable(),

                Tables\Columns\TextColumn::make('applications_count')
                    ->label('Postulaciones')
                    ->counts('applications')
                    ->sortable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Creada')
                    ->dateTime('d/m/Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\TrashedFilter::make(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    Tables\Actions\RestoreBulkAction::make(),
                    Tables\Actions\ForceDeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc')
            ->modifyQueryUsing(fn (Builder $query) => $query->where('user_id', Auth::id()));
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPlatforms::route('/'),
            'create' => Pages\CreatePlatform::route('/create'),
            'edit' => Pages\EditPlatform::route('/{record}/edit'),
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
