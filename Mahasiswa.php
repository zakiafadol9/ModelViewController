<?php

class Mahasiswa {
    private $data = [];

    public function __construct() {
        $this->data = [
            [
                "nama" => "Zaki",
                "nim" => "220101",
                "prodi" => "Informatika",
                "email" => "zaki@mail.com"
            ],
            [
                "nama" => "Alya",
                "nim" => "220102",
                "prodi" => "Sistem Informasi",
                "email" => "alya@mail.com"
            ],
            [
                "nama" => "Rizky",
                "nim" => "220103",
                "prodi" => "Teknik Komputer",
                "email" => "rizky@mail.com"
            ]
        ];
    }

    public function getAll() {
        return $this->data;
    }

    public function getByNim($nim) {
        foreach ($this->data as $m) {
            if ($m['nim'] == $nim) {
                return $m;
            }
        }
        return null;
    }
}