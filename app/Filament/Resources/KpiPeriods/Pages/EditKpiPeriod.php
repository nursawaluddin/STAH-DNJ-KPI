<?php

namespace App\Filament\Resources\KpiPeriods\Pages;

use App\Filament\Resources\KpiPeriods\KpiPeriodResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\EditRecord;
use Filament\Notifications\Notification;

class EditKpiPeriod extends EditRecord
{
    protected static string $resource = KpiPeriodResource::class;
    protected ?string $heading = 'Edit Target Kinerja';
    protected static ?string $title = 'Edit Target Kinerja';
    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()
                ->requiresConfirmation()
                ->modalHeading('Hapus Target Kinerja')
                ->modalDescription('Tindakan ini tidak dapat dibatalkan. Yakin ingin menghapus Target Kinerja ini?')
                ->modalSubmitActionLabel('Ya, Hapus')
                ->modalIcon('heroicon-o-trash')
                ->successNotificationTitle('Target Kinerja berhasil dihapus'),
            ForceDeleteAction::make()
                ->requiresConfirmation()
                ->modalHeading('Hapus Permanen Target Kinerja')
                ->modalDescription('Data akan dihapus permanen. Tindakan ini tidak dapat dibatalkan.')
                ->modalSubmitActionLabel('Ya, Hapus Permanen')
                ->modalIcon('heroicon-o-trash')
                ->successNotificationTitle('Target Kinerja dihapus permanen'),
            RestoreAction::make()
                ->successNotificationTitle('Target Kinerja berhasil dipulihkan'),
        ];
    }

    protected function getSavedNotification(): ?Notification
    {
        return Notification::make()
            ->success()
            ->title('Berhasil')
            ->body('Target Kinerja berhasil diperbarui.');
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
