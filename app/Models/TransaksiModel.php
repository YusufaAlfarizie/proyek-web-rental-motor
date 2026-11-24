<?php

namespace App\Models;

use CodeIgniter\Model;

class TransaksiModel extends Model
{
    protected $table            = 'transaksi';
    protected $primaryKey       = 'id_transaksi';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['id_motor', 'id_pelanggan', 'tanggal_sewa', 'tanggal_kembali', 'total_harga', 'status'];

    public function getTransaksi($id = false)
    {
        if ($id === false) {
            return $this->select('transaksi.*, motor.nama_motor, pelanggan.nama as nama_pelanggan')
                        ->join('motor', 'motor.id_motor = transaksi.id_motor')
                        ->join('pelanggan', 'pelanggan.id_pelanggan = transaksi.id_pelanggan')
                        ->findAll();
        }

        return $this->select('transaksi.*, motor.nama_motor, pelanggan.nama as nama_pelanggan')
                    ->join('motor', 'motor.id_motor = transaksi.id_motor')
                    ->join('pelanggan', 'pelanggan.id_pelanggan = transaksi.id_pelanggan')
                    ->where(['id_transaksi' => $id])
                    ->first();
    }
}
