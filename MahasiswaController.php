<?php
require_once 'model/Mahasiswa.php';

class MahasiswaController {

    public function index() {
        $model = new Mahasiswa();
        $dataMahasiswa = $model->getAll();

        require 'view/mahasiswa_list.php';
    }

    public function detail($nim) {
        $model = new Mahasiswa();
        $mahasiswa = $model->getByNim($nim);

        require 'view/mahasiswa_detail.php';
    }
}