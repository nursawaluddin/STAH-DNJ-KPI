<?php

namespace App\Filament\Resources\KpiIndicators\Pages;

use Hexters\HexaLite\HasHexaLite;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use App\Filament\Resources\KpiIndicators\KpiIndicatorResource;
use Filament\Notifications\Notification;

class EditKpiIndicator extends EditRecord
{
    use HasHexaLite;

    protected ?string $heading = 'Edit Capaian Kinerja';

    protected static ?string $title = 'Edit Capaian Kinerja';
    
    protected static string $resource = KpiIndicatorResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()
                ->visible(fn () => hexa()->can('indicator.delete'))
                ->requiresConfirmation()
                ->modalHeading('Hapus Capaian Kinerja')
                ->modalDescription('Tindakan ini tidak dapat dibatalkan. Yakin ingin menghapus Capaian Kinerja ini?')
                ->modalSubmitActionLabel('Ya, Hapus')
                ->modalIcon('heroicon-o-trash')
                ->successNotificationTitle('Capaian Kinerja berhasil dihapus'),
        ];
    }

    protected function getSavedNotification(): ?Notification
    {
        return Notification::make()
            ->success()
            ->title('Berhasil')
            ->body('Capaian Kinerja berhasil diperbarui.');
    }

    protected function handleRecordUpdate(\Illuminate\Database\Eloquent\Model $record, array $data): \Illuminate\Database\Eloquent\Model
    {
        try {
            return parent::handleRecordUpdate($record, $data);
        } catch (\Throwable $e) {
            Notification::make()
                ->danger()
                ->title('Gagal Menyimpan')
                ->body($e->getMessage())
                ->send();
            throw $e;
        }
    }
}
