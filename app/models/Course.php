<?php

namespace App\Models;

use Config\Database;

class Course
{
    protected $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function findById($id)
    {
        return $this->db->fetch(
            "SELECT m.*, d.nama as nama_dosen FROM matakuliah m
             LEFT JOIN dosen d ON m.id_dosen = d.id
             WHERE m.id = ?",
            [$id]
        );
    }

    public function findByCode($code)
    {
        return $this->db->fetch(
            "SELECT m.*, d.nama as nama_dosen FROM matakuliah m
             LEFT JOIN dosen d ON m.id_dosen = d.id
             WHERE m.kode = ?",
            [$code]
        );
    }

    public function getAll()
    {
        return $this->db->fetchAll(
            "SELECT m.*, d.nama as nama_dosen FROM matakuliah m
             LEFT JOIN dosen d ON m.id_dosen = d.id
             ORDER BY m.kode"
        );
    }

    public function create($data)
    {
        $sql = "INSERT INTO matakuliah (kode, nama, id_dosen, sks, semester) VALUES (?, ?, ?, ?, ?)";
        return $this->db->execute($sql, [
            $data['kode'],
            $data['nama'],
            $data['lecturer_id'],
            $data['sks'] ?? null,
            $data['semester'] ?? null
        ]);
    }

    public function update($id, $data)
    {
        $sql = "UPDATE matakuliah SET nama = ?, sks = ?, semester = ? WHERE id = ?";
        return $this->db->execute($sql, [
            $data['nama'],
            $data['sks'] ?? null,
            $data['semester'] ?? null,
            $id
        ]);
    }

    public function enrollStudent($courseId, $studentId, $semester, $tahunAkademik)
    {
        $sql = "INSERT INTO kontrak_matakuliah (id_mahasiswa, id_matakuliah, id_dosen, semester, tahun_akademik, status) 
                SELECT ?, m.id, m.id_dosen, ?, ?, 'aktif'
                FROM matakuliah m
                WHERE m.id = ?";
        return $this->db->execute($sql, [
            $studentId,
            $semester,
            $tahunAkademik,
            $courseId
        ]);
    }

    public function getEnrolledStudents($courseId)
    {
        return $this->db->fetchAll(
            "SELECT m.*, p.email FROM mahasiswa m
             INNER JOIN pengguna p ON m.id_pengguna = p.id
             INNER JOIN kontrak_matakuliah km ON m.id = km.id_mahasiswa
             WHERE km.id_matakuliah = ? AND km.status = 'aktif'
             ORDER BY m.npm",
            [$courseId]
        );
    }
}
