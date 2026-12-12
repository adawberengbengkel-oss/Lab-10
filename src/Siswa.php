<?php

declare(strict_types=1);

class Siswa
{
    private string $nis;
    private string $nama;

    public function __construct(string $nis, string $nama)
    {
        $this->nis = $nis;
        $this->nama = $nama;
    }

    public function getNis(): string
    {
        return $this->nis;
    }

    public function getNama(): string
    {
        return $this->nama;
    }
}
