<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\BukuModel;

class BukuController extends BaseController
{
    protected $buku;

    public function __construct()
    {
        $this->buku = new BukuModel();
    }

    // Admin Section

    // Lihat Semua Buku (Admin)
    public function index()
    {
        $buku = $this->buku->paginate(5, 'buku');
        $pager = $this->buku->pager;

        return view('admin/buku', [
            'title' => 'Kelola Buku',
            'buku'  => $buku,
            'pager' => $pager
        ]);
    }

    // Form Tambah Buku (Admin)
    public function create()
    {
        return view('components/formTambahBuku', [
            'title' => 'Tambah Buku'
        ]);
    }

    // Simpan Buku (Admin)
    public function store()
    {
        $cover = $this->request->getFile('cover');
        $namaCover = null;

        if ($cover && $cover->isValid() && ! $cover->hasMoved()) {
            $namaCover = $cover->getRandomName();
            $cover->move('uploads/cover', $namaCover);
        }

        $this->buku->insert([
            'judul'            => $this->request->getPost('judul'),
            'penulis'          => $this->request->getPost('penulis'),
            'tahun_terbit'     => $this->request->getPost('tahun_terbit'),
            'tahun_registrasi' => $this->request->getPost('tahun_registrasi'),
            'penerbit'         => $this->request->getPost('penerbit'),
            'jumlah'           => $this->request->getPost('jumlah'),
            'deskripsi'        => $this->request->getPost('deskripsi'),
            'cover'            => $namaCover,
        ]);

        return redirect()->to('/admin/buku')
                         ->with('success', 'Buku berhasil ditambahkan');
    }

    // Form Edit Buku (Admin)
    public function edit($id)
    {
        return view('components/formEditBuku', [
            'title' => 'Edit Buku',
            'buku'  => $this->buku->find($id)
        ]);
    }

    // Update Buku (Admin)
    public function update($id)
    {
        $cover = $this->request->getFile('cover');
        $bukuLama = $this->buku->find($id);

        $namaCover = $bukuLama['cover'];

        if ($cover && $cover->isValid() && ! $cover->hasMoved()) {
            $namaCover = $cover->getRandomName();
            $cover->move('uploads/cover', $namaCover);
        }

        $this->buku->update($id, [
            'judul'        => $this->request->getPost('judul'),
            'penulis'      => $this->request->getPost('penulis'),
            'tahun_terbit' => $this->request->getPost('tahun_terbit'),
            'penerbit'     => $this->request->getPost('penerbit'),
            'jumlah'       => $this->request->getPost('jumlah'),
            'deskripsi'    => $this->request->getPost('deskripsi'),
            'cover'        => $namaCover
        ]);

        return redirect()->to('/admin/buku')
                         ->with('success', 'Buku berhasil diperbarui');
    }

    // Hapus Buku (Admin)
    public function delete($id)
    {
        $this->buku->delete($id);
        return redirect()->to('/admin/buku');
    }

    // Anggota Section
    // Halaman buku untuk anggota
   public function anggotaIndex()
    {
    $keyword = $this->request->getGet('keyword');

    if ($keyword) {
        $buku = $this->buku
                     ->like('judul', $keyword)
                     ->findAll();
    } else {
        $buku = $this->buku->findAll();
    }

    return view('anggota/buku', [
        'title'   => 'Koleksi Buku',
        'buku'    => $buku,
        'keyword' => $keyword
    ]);
    }

    // Pencarian buku
    public function ajaxSearch()
    {
    if ($this->request->isAJAX()) {
        $keyword = $this->request->getGet('keyword');

        $buku = $this->buku
                     ->like('judul', $keyword)
                     ->findAll();

        return view('anggota/buku_card_partial', ['buku' => $buku]);
    }

    // Jika bukan AJAX redirect
    return redirect()->to('anggota/buku');
    }

    // Detail buku untuk anggota
    public function anggotaDetail($id)
    {
        $data = [
            'title' => 'Detail Buku',
            'buku'  => $this->buku->find($id)
        ];

        return view('anggota/detailBuku', $data);
    }
}
