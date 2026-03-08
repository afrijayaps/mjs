<?php

namespace App\Filament\Resources\ContractUmbrellas\Pages;

use App\Enums\ContractStatus;
use App\Filament\Resources\ContractUmbrellas\ContractUmbrellaResource;
use App\Models\Cage;
use App\Models\Farm;
use App\Models\Plasma;
use App\Services\ContractChildGenerator;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Throwable;

class EditContractUmbrella extends EditRecord
{
    protected static string $resource = ContractUmbrellaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            Action::make('generate_child_contracts')
                ->label('Generate Kontrak Turunan (Bulk)')
                ->modalHeading('Generate Kontrak Turunan (Bulk)')
                ->modalSubmitActionLabel('Generate')
                ->modalWidth('7xl')
                ->form([
                    Repeater::make('targets')
                        ->label('Target Plasma / Farm / Kandang')
                        ->schema([
                            Select::make('plasma_id')
                                ->label('Plasma')
                                ->options(static fn (): array => Plasma::query()
                                    ->orderBy('name')
                                    ->pluck('name', 'id')
                                    ->all())
                                ->required()
                                ->searchable()
                                ->preload()
                                ->live()
                                ->afterStateUpdated(function (Set $set): void {
                                    $set('farm_id', null);
                                    $set('cage_id', null);
                                }),
                            Select::make('farm_id')
                                ->label('Farm')
                                ->required()
                                ->options(static fn (Get $get): array => blank($get('plasma_id'))
                                    ? []
                                    : Farm::query()
                                        ->where('plasma_id', $get('plasma_id'))
                                        ->orderBy('name')
                                        ->pluck('name', 'id')
                                        ->all())
                                ->searchable()
                                ->preload()
                                ->live()
                                ->disabled(static fn (Get $get): bool => blank($get('plasma_id')))
                                ->afterStateUpdated(fn (Set $set) => $set('cage_id', null)),
                            Select::make('cage_id')
                                ->label('Kandang')
                                ->required()
                                ->options(static fn (Get $get): array => blank($get('farm_id'))
                                    ? []
                                    : Cage::query()
                                        ->where('farm_id', $get('farm_id'))
                                        ->orderBy('name')
                                        ->pluck('name', 'id')
                                        ->all())
                                ->searchable()
                                ->preload()
                                ->disabled(static fn (Get $get): bool => blank($get('farm_id'))),
                            TextInput::make('contract_number')
                                ->label('Nomor Kontrak Turunan')
                                ->maxLength(100)
                                ->placeholder('Auto: {nomor-payung}-001')
                                ->helperText('Kosongkan untuk nomor otomatis (tetap bisa diedit sebelum simpan).'),
                            DatePicker::make('contract_date')
                                ->label('Tanggal Kontrak')
                                ->required()
                                ->default(fn () => $this->getRecord()->contract_date?->toDateString() ?? now()->toDateString()),
                            Select::make('status')
                                ->label('Status')
                                ->required()
                                ->options(ContractStatus::options())
                                ->default(function (): string {
                                    $status = $this->getRecord()->status;

                                    return $status instanceof ContractStatus
                                        ? $status->value
                                        : (string) $status;
                                }),
                            Textarea::make('notes')
                                ->label('Catatan')
                                ->rows(2)
                                ->columnSpanFull(),
                        ])
                        ->minItems(1)
                        ->defaultItems(1)
                        ->addActionLabel('Tambah Target')
                        ->columns(3)
                        ->columnSpanFull()
                        ->required(),
                ])
                ->action(function (array $data): void {
                    $targets = collect($data['targets'] ?? [])
                        ->filter(static fn (array $row): bool => filled($row['plasma_id'] ?? null)
                            && filled($row['farm_id'] ?? null)
                            && filled($row['cage_id'] ?? null))
                        ->map(static fn (array $row): array => [
                            'plasma_id' => (int) $row['plasma_id'],
                            'farm_id' => (int) $row['farm_id'],
                            'cage_id' => (int) $row['cage_id'],
                            'contract_number' => $row['contract_number'] ?? null,
                            'contract_date' => $row['contract_date'] ?? null,
                            'status' => $row['status'] ?? null,
                            'notes' => $row['notes'] ?? null,
                        ])
                        ->values()
                        ->all();

                    if ($targets === []) {
                        Notification::make()
                            ->title('Target kontrak turunan belum diisi.')
                            ->danger()
                            ->send();

                        return;
                    }

                    try {
                        $created = app(ContractChildGenerator::class)->generate($this->getRecord(), $targets);

                        Notification::make()
                            ->title('Kontrak turunan berhasil dibuat.')
                            ->body(sprintf('%d kontrak turunan berhasil digenerate.', count($created)))
                            ->success()
                            ->send();
                    } catch (Throwable $exception) {
                        Notification::make()
                            ->title('Generate kontrak turunan gagal.')
                            ->body($exception->getMessage())
                            ->danger()
                            ->send();
                    }
                }),
            DeleteAction::make(),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }
}
