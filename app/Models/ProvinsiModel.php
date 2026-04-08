<?php

namespace App\Models;
use CodeIgniter\Model;

class ProvinsiModel extends Model
{
    protected $table = 'td_provinsi';
    protected $primaryKey = 'id_prov';
    protected $allowedFields = ['id_kota', 'nama_prov'];

    public function getWithKota()
    {
        return $this->select('td_provinsi.*, td_kota.nama_kota')
                ->join('td_kota', 'td_kota.id_kota = td_provinsi.id_kota')
                ->findAll();
    }
}