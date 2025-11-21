<?php

namespace App\Filament\Resources\KpiSubmissions\Pages;

use App\Filament\Resources\KpiSubmissions\KpiSubmissionResource;
use Filament\Resources\Pages\CreateRecord;
use Filament\Notifications\Notification;

class CreateKpiSubmission extends CreateRecord
{
    protected ?string $heading = 'Buat Laporan Kinerja';
    protected static ?string $title = 'Buat Laporan Kinerja';
    protected static string $resource = KpiSubmissionResource::class;

    protected function getCreatedNotification(): ?Notification
    {
        return Notification::make()
            ->success()
            ->title('Berhasil')
            ->body('Laporan Kinerja berhasil dibuat.');
    }

    protected function handleRecordCreation(array $data): \Illuminate\Database\Eloquent\Model
    {
        try {
            return parent::handleRecordCreation($data);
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
