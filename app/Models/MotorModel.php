<?php

namespace App\Models;

use CodeIgniter\Model;

class MotorModel extends Model
{
    protected $table            = 'motor';
    protected $primaryKey       = 'id_motor';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['nama_motor', 'merk', 'tahun', 'plat_nomor', 'harga_sewa', 'gambar', 'status'];

    public function getMotor($id = false)
    {
        if ($id === false) {
            return $this->findAll();
        }

        return $this->where(['id_motor' => $id])->first();
    }
}
