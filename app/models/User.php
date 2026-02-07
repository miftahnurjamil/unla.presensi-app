<?php

namespace App\Models;

use Config\Database;

class User
{
    protected $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function findByUsername($username)
    {
        return $this->db->fetch(
            "SELECT * FROM pengguna WHERE nama_pengguna = ?",
            [$username]
        );
    }

    public function findById($id)
    {
        return $this->db->fetch(
            "SELECT * FROM pengguna WHERE id = ?",
            [$id]
        );
    }

    public function create($data)
    {
        $sql = "INSERT INTO pengguna (nama_pengguna, sandi, peran, email) VALUES (?, ?, ?, ?)";
        return $this->db->execute($sql, [
            $data['username'],
            $data['password'],
            $data['role'],
            $data['email'] ?? null
        ]);
    }

    public function update($id, $data)
    {
        $sql = "UPDATE pengguna SET email = ? WHERE id = ?";
        return $this->db->execute($sql, [
            $data['email'] ?? null,
            $id
        ]);
    }

    public function getAll()
    {
        return $this->db->fetchAll("SELECT * FROM pengguna");
    }

    public function getUserWithRole($id)
    {
        return $this->db->fetch(
            "SELECT p.*, 
                    CASE 
                        WHEN p.peran = 'dosen' THEN d.nip
                        WHEN p.peran = 'mahasiswa' THEN m.npm
                    END as nomor_identitas
            FROM pengguna p
            LEFT JOIN dosen d ON p.id = d.id_pengguna AND p.peran = 'dosen'
            LEFT JOIN mahasiswa m ON p.id = m.id_pengguna AND p.peran = 'mahasiswa'
            WHERE p.id = ?",
            [$id]
        );
    }
}
