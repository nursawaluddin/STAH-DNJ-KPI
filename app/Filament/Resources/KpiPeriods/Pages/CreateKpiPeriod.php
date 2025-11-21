<?php

namespace App\Filament\Resources\KpiPeriods\Pages;

use App\Filament\Resources\KpiPeriods\KpiPeriodResource;
use Filament\Resources\Pages\CreateRecord;
use Filament\Notifications\Notification;

class CreateKpiPeriod extends CreateRecord
{
    protected ?string $heading = 'Buat Target Kinerja';
    protected static ?string $title = 'Buat Targt Kinerja';
    protected static string $resource = KpiPeriodResource::class;

    protected function getCreatedNotification(): ?Notification
    {
        return Notification::make()
            ->success()
            ->title('Berhasil')
            ->body('Target Kinerja berhasil dibuat.');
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
