<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\kpi_indicator;

class KpiIndicatorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $map = [
            'Ketua' => [
                ['name'=>'Laporan umum STAH','weight'=>50,'target_unit'=>'dokumen','target_value'=>1],
                ['name'=>'Lampiran seluruh laporan kinerja','weight'=>50,'target_unit'=>'dokumen','target_value'=>1],
            ],
            'LP3M' => collect(['Rencana kerja','Penelitian','PkM','Publikasi','Rencana tindaklanjut'])
                        ->map(fn($n)=>['name'=>"{$n} LP3M",'weight'=>20])->all(),
            'LPM'  => collect(['Dokumen LPM','Rencana kerja','Capaian tiap semester','Pengembangan kinerja','Rencana tindaklanjut'])
                        ->map(fn($n)=>['name'=>$n,'weight'=>20])->all(),
            'AMI'  => collect(['Rencana kerja','Capaian audit','Tindaklanjut','Pengembangan','Rencana tindaklanjut'])
                        ->map(fn($n)=>['name'=>"{$n} AMI",'weight'=>20])->all(),
            'Waka II' => collect(['Rencana pengembangan SDM','Capaian SDM','Capaian bidang SDM/Adm/Keu/Sarpras','Monev','Rencana tindaklanjut'])
                        ->map(fn($n)=>['name'=>$n,'weight'=>20])->all(),
            'Kasubbag Administrasi Umum' => [
                ['name'=>'Buku Manual Surat & SK','weight'=>33.33],
                ['name'=>'Tautan SK, MoU, ST, Kegiatan','weight'=>33.33],
                ['name'=>'Rencana tindaklanjut','weight'=>33.33],
            ],
            'Kabag AUAK' => collect(['Rencana bidang keuangan','Capaian administrasi umum','Capaian penggunaan keuangan','Sumber pendanaan','Rencana tindaklanjut'])
                        ->map(fn($n)=>['name'=>$n,'weight'=>20])->all(),
            'Kasubbag Inventaris Umum' => [
                ['name'=>'Rencana kerja inventaris','weight'=>33.33],
                ['name'=>'Capaian sarpras','weight'=>33.33],
                ['name'=>'Rencana tindaklanjut','weight'=>33.33],
            ],
            'Perpustakaan' => [
                ['name'=>'Rencana kerja perpustakaan','weight'=>25],
                ['name'=>'Capaian (pengadaan/layanan/pengembangan)','weight'=>25],
                ['name'=>'Jumlah koleksi (DDC)','weight'=>25],
                ['name'=>'Rencana tindaklanjut','weight'=>25],
            ],
            'Lab AV (Hanantara TV)' => [
                ['name'=>'Rencana kerja Hanantara TV','weight'=>25],
                ['name'=>'Jumlah video tiap semester','weight'=>25],
                ['name'=>'Monetisasi Adsense','weight'=>25],
                ['name'=>'Rencana tindaklanjut','weight'=>25],
            ],
            'IT' => [
                ['name'=>'Rencana kerja IT','weight'=>33.33],
                ['name'=>'Perkembangan jurnal/website','weight'=>33.33],
                ['name'=>'Rencana tindaklanjut','weight'=>33.33],
            ],
            // Tambah klaster Waka I / Waka III sesuai butir di template Anda (16.67% per item)
        ];

        foreach ($map as $role => $items) {
            foreach ($items as $i) {
                kpi_indicator::firstOrCreate(
                    ['role_key'=>$role,'name'=>$i['name']],
                    ['weight'=>$i['weight'],'target_value'=>$i['target_value'] ?? null,'target_unit'=>$i['target_unit'] ?? null]
                );
            }
        }
    }
}
