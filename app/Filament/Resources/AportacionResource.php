<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AportacionResource\Pages;
use App\Filament\Resources\AportacionResource\RelationManagers;
use App\Models\Aportacion;
use App\Models\Persona;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Tables\Actions\BulkAction;
use Filament\Notifications\Notification;
use Filament\Tables\Actions\DeleteBulkAction;

class AportacionResource extends Resource
{
    public static ?string $model = Aportacion::class;

    protected static ?string $navigationIcon = 'heroicon-o-currency-dollar';
    public static ?string $navigationGroup = 'Gestión de Datos'; // Opcional, solo para menú
    public static ?string $navigationLabel = 'Aportaciones'; // Lo que aparece en el menú
    protected static ?string $modelLabel = 'Aportaciones';
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('id_persona')
                    ->label('Persona')
                    ->relationship('persona', 'nombre')
                    ->required(),

                Forms\Components\TextInput::make('anio')->numeric()->required()->label(label: 'Año'),
                Forms\Components\Select::make('mes')->options([
                    'Enero' => 'Enero', 'Febrero' => 'Febrero', 'Marzo' => 'Marzo',
                    'Abril' => 'Abril', 'Mayo' => 'Mayo', 'Junio' => 'Junio',
                    'Julio' => 'Julio', 'Agosto' => 'Agosto', 'Septiembre' => 'Septiembre',
                    'Octubre' => 'Octubre', 'Noviembre' => 'Noviembre', 'Diciembre' => 'Diciembre',
                ])->required(),

                Forms\Components\TextInput::make('monto')->numeric()->required(),
                Forms\Components\TextInput::make('multa')->numeric(),
                Forms\Components\DatePicker::make('fecha_pago'),
                Forms\Components\Select::make('estado_pago')->options([
                    'Pagado' => 'Pagado',
                    'Pendiente' => 'Pendiente',
                    'Multa' => 'Multa',
                ])->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('persona.nombre')->label('Persona'),
                Tables\Columns\TextColumn::make('anio')->label('Año'),
                Tables\Columns\TextColumn::make('mes'),
                Tables\Columns\TextColumn::make('monto')->money('HNL'),
                Tables\Columns\TextColumn::make('estado_pago'),
                Tables\Columns\IconColumn::make('estado')->boolean(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('estado_pago')->options([
                    'Pagado' => 'Pagado',
                    'Pendiente' => 'Pendiente',
                    'Multa' => 'Multa',
                ]),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                // Activar
                BulkAction::make('activar')
                    ->label('Activar')
                    ->action(fn ($records) =>
                        $records->each(fn ($record) => $record->update(['estado' => 1]))
                    )
                    ->after(fn ($records) =>
                        Notification::make()
                            ->title('Personas activadas')
                            ->body(count($records) . ' personas fueron activadas correctamente.')
                            ->success()
                            ->send()
                    )
                    ->requiresConfirmation()
                    ->color('success')
                    ->icon('heroicon-o-check-circle'),
            
                // Desactivar
                BulkAction::make('desactivar')
                    ->label('Desactivar')
                    ->action(fn ($records) =>
                        $records->each(fn ($record) => $record->update(['estado' => 0]))
                    )
                    ->after(fn ($records) =>
                        Notification::make()
                            ->title('Personas desactivadas')
                            ->body(count($records) . ' personas fueron desactivadas correctamente.')
                            ->success()
                            ->send()
                    )
                    ->requiresConfirmation()
                    ->color('danger')
                    ->icon('heroicon-o-x-circle'),
            
                // Eliminar físicamente
                DeleteBulkAction::make()
                    ->label('Eliminar')
                    ->after(fn ($records) =>
                        Notification::make()
                            ->title('Personas eliminadas')
                            ->body(count($records) . ' personas fueron eliminadas correctamente.')
                            ->success()
                            ->send()
                    )
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAportacions::route('/'),
            'create' => Pages\CreateAportacion::route('/create'),
            'edit' => Pages\EditAportacion::route('/{record}/edit'),
        ];
    }

}
