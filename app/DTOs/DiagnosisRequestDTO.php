<?php

namespace App\DTOs;

class DiagnosisRequestDTO
{
    public function __construct(
        public readonly int $vehicleId,
        public readonly int $km,
        public readonly string $gejala,
        public readonly string $merk,
        public readonly string $tipeMotor,
        public readonly string $kategori,
        public readonly int $tahun
    ) {}

    public function toArray(): array
    {
        return [
            'merk' => $this->merk,
            'tipe_motor' => $this->tipeMotor,
            'kategori' => $this->kategori,
            'tahun' => $this->tahun,
            'km' => $this->km,
            'gejala' => $this->gejala,
        ];
    }
}
