<?php

namespace App\Controllers;

use App\Models\MotorModel;
use App\Models\PelangganModel;
use App\Models\TransaksiModel;

class Admin extends BaseController
{
    protected $motorModel;
    protected $pelangganModel;
    protected $transaksiModel;

    public function __construct()
    {
        $this->motorModel = new MotorModel();
        $this->pelangganModel = new PelangganModel();
        $this->transaksiModel = new TransaksiModel();
    }

    public function index()
    {
        if (!session()->get('login')) return redirect()->to('/auth');

        $data = [
            'title' => 'Dashboard',
            'motor' => $this->motorModel->countAllResults(),
            'pelanggan' => $this->pelangganModel->countAllResults(),
            'transaksi' => $this->transaksiModel->countAllResults(),
            'katalog' => $this->motorModel->orderBy('id_motor', 'DESC')->findAll(6)
        ];

        return view('admin/dashboard', $data);
    }

    // ================= MOTOR ================= //
    public function motor()
    {
        if (!session()->get('login')) return redirect()->to('/auth');
        $data = [
            'title' => 'Data Motor',
            'motor' => $this->motorModel->findAll()
        ];
        return view('admin/motor/index', $data);
    }

    public function tambah_motor()
    {
        if (!session()->get('login')) return redirect()->to('/auth');
        $data = ['title' => 'Tambah Motor'];
        return view('admin/motor/tambah', $data);
    }

    public function simpan_motor()
    {
        $fileGambar = $this->request->getFile('gambar');
        $namaGambar = $fileGambar->getRandomName();
        $fileGambar->move('assets/img', $namaGambar);

        $this->motorModel->insert([
            'nama_motor' => $this->request->getPost('nama_motor'),
            'merk' => $this->request->getPost('merk'),
            'tahun' => $this->request->getPost('tahun'),
            'plat_nomor' => $this->request->getPost('plat'),
            'harga_sewa' => $this->request->getPost('harga'),
            'gambar' => $namaGambar,
            'status' => 'tersedia'
        ]);

        session()->setFlashdata('pesan', 'Data motor berhasil ditambahkan.');
        return redirect()->to('/admin/motor');
    }

    public function edit_motor($id)
    {
        if (!session()->get('login')) return redirect()->to('/auth');
        $data = [
            'title' => 'Edit Motor',
            'motor' => $this->motorModel->find($id)
        ];
        return view('admin/motor/edit', $data);
    }

    public function update_motor($id)
    {
        $fileGambar = $this->request->getFile('gambar');
        $dataLama = $this->motorModel->find($id);
        
        if ($fileGambar->getError() == 4) {
            $namaGambar = $dataLama['gambar'];
        } else {
            $namaGambar = $fileGambar->getRandomName();
            $fileGambar->move('assets/img', $namaGambar);
            if(file_exists('assets/img/' . $dataLama['gambar'])) {
                unlink('assets/img/' . $dataLama['gambar']);
            }
        }

        $this->motorModel->update($id, [
            'nama_motor' => $this->request->getPost('nama_motor'),
            'merk' => $this->request->getPost('merk'),
            'tahun' => $this->request->getPost('tahun'),
            'plat_nomor' => $this->request->getPost('plat'),
            'harga_sewa' => $this->request->getPost('harga'),
            'gambar' => $namaGambar,
            'status' => $this->request->getPost('status')
        ]);

        session()->setFlashdata('pesan', 'Data motor berhasil diubah.');
        return redirect()->to('/admin/motor');
    }

    public function hapus_motor($id)
    {
        $motor = $this->motorModel->find($id);
        if(file_exists('assets/img/' . $motor['gambar'])) {
            unlink('assets/img/' . $motor['gambar']);
        }
        $this->motorModel->delete($id);
        session()->setFlashdata('pesan', 'Data motor berhasil dihapus.');
        return redirect()->to('/admin/motor');
    }

    // ================= PELANGGAN ================= //
    public function pelanggan()
    {
        if (!session()->get('login')) return redirect()->to('/auth');
        $data = [
            'title' => 'Data Pelanggan',
            'pelanggan' => $this->pelangganModel->findAll()
        ];
        return view('admin/pelanggan/index', $data);
    }

    public function tambah_pelanggan()
    {
        if (!session()->get('login')) return redirect()->to('/auth');
        $data = ['title' => 'Tambah Pelanggan'];
        return view('admin/pelanggan/tambah', $data);
    }

    public function simpan_pelanggan()
    {
        $this->pelangganModel->insert([
            'nama' => $this->request->getPost('nama'),
            'alamat' => $this->request->getPost('alamat'),
            'no_hp' => $this->request->getPost('no_hp'),
            'no_ktp' => $this->request->getPost('no_ktp')
        ]);

        session()->setFlashdata('pesan', 'Data pelanggan berhasil ditambahkan.');
        return redirect()->to('/admin/pelanggan');
    }

    public function edit_pelanggan($id)
    {
        if (!session()->get('login')) return redirect()->to('/auth');
        $data = [
            'title' => 'Edit Pelanggan',
            'pelanggan' => $this->pelangganModel->find($id)
        ];
        return view('admin/pelanggan/edit', $data);
    }

    public function update_pelanggan($id)
    {
        $this->pelangganModel->update($id, [
            'nama' => $this->request->getPost('nama'),
            'alamat' => $this->request->getPost('alamat'),
            'no_hp' => $this->request->getPost('no_hp'),
            'no_ktp' => $this->request->getPost('no_ktp')
        ]);

        session()->setFlashdata('pesan', 'Data pelanggan berhasil diubah.');
        return redirect()->to('/admin/pelanggan');
    }

    public function hapus_pelanggan($id)
    {
        $this->pelangganModel->delete($id);
        session()->setFlashdata('pesan', 'Data pelanggan berhasil dihapus.');
        return redirect()->to('/admin/pelanggan');
    }

    // ================= TRANSAKSI ================= //
    public function transaksi()
    {
        if (!session()->get('login')) return redirect()->to('/auth');
        $data = [
            'title' => 'Data Transaksi',
            'transaksi' => $this->transaksiModel->getTransaksi()
        ];
        return view('admin/transaksi/index', $data);
    }

    public function tambah_transaksi()
    {
        if (!session()->get('login')) return redirect()->to('/auth');
        $data = [
            'title' => 'Tambah Transaksi',
            'motor' => $this->motorModel->where('status', 'tersedia')->findAll(),
            'pelanggan' => $this->pelangganModel->findAll()
        ];
        return view('admin/transaksi/tambah', $data);
    }

    public function simpan_transaksi()
    {
        $id_motor = $this->request->getPost('motor');
        $tgl_sewa = $this->request->getPost('tgl_sewa');
        $tgl_kembali = $this->request->getPost('tgl_kembali');
        
        $motor = $this->motorModel->find($id_motor);
        $start = strtotime($tgl_sewa);
        $end = strtotime($tgl_kembali);
        $lama = ($end - $start) / (60*60*24);
        
        if ($lama < 1) $lama = 1;
        $total = $lama * $motor['harga_sewa'];

        $this->transaksiModel->insert([
            'id_motor' => $id_motor,
            'id_pelanggan' => $this->request->getPost('pelanggan'),
            'tanggal_sewa' => $tgl_sewa,
            'tanggal_kembali' => $tgl_kembali,
            'total_harga' => $total,
            'status' => 'belum_selesai'
        ]);

        $this->motorModel->update($id_motor, ['status' => 'disewa']);

        session()->setFlashdata('pesan', 'Transaksi berhasil ditambahkan.');
        return redirect()->to('/admin/transaksi');
    }

    public function selesai_transaksi($id)
    {
        $transaksi = $this->transaksiModel->find($id);
        $this->motorModel->update($transaksi['id_motor'], ['status' => 'tersedia']);
        $this->transaksiModel->update($id, ['status' => 'selesai']);

        session()->setFlashdata('pesan', 'Transaksi telah diselesaikan.');
        return redirect()->to('/admin/transaksi');
    }

    // ================= LAPORAN ================= //
    public function laporan()
    {
        if (!session()->get('login')) return redirect()->to('/auth');
        $data = [
            'title' => 'Laporan Transaksi',
            'transaksi' => $this->transaksiModel->getTransaksi()
        ];
        return view('admin/laporan/index', $data);
    }
}
