<?php

namespace App\Filament\Resources\CheckIns\Tables;

use App\Enums\ContractStatus;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class CheckInsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('check_in_date')
                    ->label('Tanggal')
                    ->date()
                    ->sortable(),
                TextColumn::make('contract.contract_number')
                    ->label('Kontrak Turunan')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('contract.status')
                    ->label('Status Kontrak')
                    ->badge()
                    ->formatStateUsing(static fn ($state): string => $state instanceof ContractStatus ? ucfirst($state->value) : ucfirst((string) $state))
                    ->sortable(),
                TextColumn::make('plasma.name')
                    ->label('Plasma')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('farm.name')
                    ->label('Farm')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('cage.name')
                    ->label('Kandang')
                    ->searchable(),
                TextColumn::make('initial_population')
                    ->label('Populasi')
                    ->numeric()
                    ->sortable(),
            ])
            ->filters([
                TrashedFilter::make(),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make(),
                RestoreAction::make(),
                ForceDeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ])
            ->defaultSort('id', 'desc');
    }
}
