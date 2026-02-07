<?php

namespace App\Models;

use Config\Database;

class Lecturer
{
    protected $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function findByNIP($nip)
    {
        return $this->db->fetch(
            "SELECT d.*, p.nama_pengguna, p.email FROM dosen d 
             LEFT JOIN pengguna p ON d.id_pengguna = p.id 
             WHERE d.nip = ?",
            [$nip]
        );
    }

    public function findById($id)
    {
        return $this->db->fetch(
            "SELECT d.*, p.nama_pengguna, p.email FROM dosen d 
             LEFT JOIN pengguna p ON d.id_pengguna = p.id 
             WHERE d.id = ?",
            [$id]
        );
    }

    public function findByUserId($userId)
    {
        return $this->db->fetch(
            "SELECT * FROM dosen WHERE id_pengguna = ?",
            [$userId]
        );
    }

    public function getCourses($lecturerId)
    {
        return $this->db->fetchAll(
            "SELECT * FROM matakuliah WHERE id_dosen = ? ORDER BY kode",
            [$lecturerId]
        );
    }

    public function getAll()
    {
        return $this->db->fetchAll(
            "SELECT d.*, p.nama_pengguna, p.email FROM dosen d 
             LEFT JOIN pengguna p ON d.id_pengguna = p.id 
             ORDER BY d.nama"
        );
    }

    public function create($data)
    {
        $sql = "INSERT INTO dosen (id_pengguna, nip, nama, departemen) VALUES (?, ?, ?, ?)";
        return $this->db->execute($sql, [
            $data['user_id'],
            $data['nip'],
            $data['nama'],
            $data['departemen'] ?? null
        ]);
    }

    public function update($id, $data)
    {
        $sql = "UPDATE dosen SET nama = ?, departemen = ? WHERE id = ?";
        return $this->db->execute($sql, [
            $data['nama'],
            $data['departemen'] ?? null,
            $id
        ]);
    }
}
