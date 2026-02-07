<?php

namespace App\Models;

use Config\Database;

class Student
{
    protected $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function findByNPM($npm)
    {
        return $this->db->fetch(
            "SELECT m.*, p.nama_pengguna, p.email FROM mahasiswa m 
             LEFT JOIN pengguna p ON m.id_pengguna = p.id 
             WHERE m.npm = ?",
            [$npm]
        );
    }

    public function findById($id)
    {
        return $this->db->fetch(
            "SELECT m.*, p.nama_pengguna, p.email FROM mahasiswa m 
             LEFT JOIN pengguna p ON m.id_pengguna = p.id 
             WHERE m.id = ?",
            [$id]
        );
    }

    public function findByUserId($userId)
    {
        return $this->db->fetch(
            "SELECT * FROM mahasiswa WHERE id_pengguna = ?",
            [$userId]
        );
    }

    public function findByQRCode($qrCode)
    {
        return $this->db->fetch(
            "SELECT * FROM mahasiswa WHERE kode_qr = ?",
            [$qrCode]
        );
    }

    public function getCourses($studentId)
    {
        return $this->db->fetchAll(
            "SELECT m.*, d.nama as nama_dosen FROM matakuliah m
             INNER JOIN kontrak_matakuliah km ON m.id = km.id_matakuliah
             INNER JOIN dosen d ON m.id_dosen = d.id
             WHERE km.id_mahasiswa = ? AND km.status = 'aktif'
             ORDER BY m.kode",
            [$studentId]
        );
    }

    public function getAll()
    {
        return $this->db->fetchAll(
            "SELECT m.*, p.nama_pengguna, p.email FROM mahasiswa m 
             LEFT JOIN pengguna p ON m.id_pengguna = p.id 
             ORDER BY m.npm"
        );
    }

    public function create($data)
    {
        $sql = "INSERT INTO mahasiswa (id_pengguna, npm, nama, email, telepon, kode_qr) VALUES (?, ?, ?, ?, ?, ?)";
        return $this->db->execute($sql, [
            $data['user_id'],
            $data['npm'],
            $data['nama'],
            $data['email'] ?? null,
            $data['telepon'] ?? null,
            $this->generateQRCode($data['npm'])
        ]);
    }

    public function update($id, $data)
    {
        $sql = "UPDATE mahasiswa SET nama = ?, email = ?, telepon = ? WHERE id = ?";
        return $this->db->execute($sql, [
            $data['nama'],
            $data['email'] ?? null,
            $data['telepon'] ?? null,
            $id
        ]);
    }

    public function generateQRCode($npm)
    {
        return 'NPM_' . $npm . '_' . time();
    }
}
