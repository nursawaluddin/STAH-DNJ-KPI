<?php

namespace App\Filament\Resources\KpiSubmissions\Pages;

use App\Filament\Resources\KpiSubmissions\KpiSubmissionResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Filament\Notifications\Notification;

class EditKpiSubmission extends EditRecord
{
    protected ?string $heading = 'Edit Laporan Kinerja';
    protected static ?string $title = 'Edit Laporan Kinerja';
    protected static string $resource = KpiSubmissionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()
                ->visible(fn () => hexa()->can('submission.delete'))
                ->requiresConfirmation()
                ->modalHeading('Hapus Laporan Kinerja')
                ->modalDescription('Tindakan ini tidak dapat dibatalkan. Yakin ingin menghapus Laporan Kinerja ini?')
                ->modalSubmitActionLabel('Ya, Hapus')
                ->modalIcon('heroicon-o-trash')
                ->successNotificationTitle('Laporan Kinerja berhasil dihapus'),
        ];
    }

    protected function getSavedNotification(): ?Notification
    {
        return Notification::make()
            ->success()
            ->title('Berhasil')
            ->body('Laporan Kinerja berhasil diperbarui.');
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
