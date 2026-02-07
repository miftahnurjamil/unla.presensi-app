<?php

namespace App\Models;

use Config\Database;

class Attendance
{
    protected $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function createSession($data)
    {
        $sql = "INSERT INTO sesi_kehadiran (id_matakuliah, id_dosen, waktu_mulai, status) VALUES (?, ?, ?, 'aktif')";
        $this->db->execute($sql, [
            $data['course_id'],
            $data['lecturer_id'],
            date('Y-m-d H:i:s')
        ]);
        return $this->db->lastInsertId();
    }

    public function closeSession($sessionId)
    {
        $sql = "UPDATE sesi_kehadiran SET waktu_selesai = ?, status = 'selesai' WHERE id = ?";
        return $this->db->execute($sql, [
            date('Y-m-d H:i:s'),
            $sessionId
        ]);
    }

    public function getActiveSession($courseId)
    {
        return $this->db->fetch(
            "SELECT * FROM sesi_kehadiran WHERE id_matakuliah = ? AND status = 'aktif' ORDER BY waktu_mulai DESC LIMIT 1",
            [$courseId]
        );
    }

    public function recordAttendance($sessionId, $studentId, $npm)
    {
        // Check if already recorded
        $existing = $this->db->fetch(
            "SELECT * FROM catatan_kehadiran WHERE id_sesi = ? AND id_mahasiswa = ?",
            [$sessionId, $studentId]
        );

        if ($existing) {
            return false;
        }

        $sql = "INSERT INTO catatan_kehadiran (id_sesi, id_mahasiswa, npm, waktu_scan, attended) VALUES (?, ?, ?, ?, 1)";
        return $this->db->execute($sql, [
            $sessionId,
            $studentId,
            $npm,
            date('Y-m-d H:i:s')
        ]);
    }

    public function getSessionAttendance($sessionId)
    {
        return $this->db->fetchAll(
            "SELECT ch.*, m.npm, m.nama FROM catatan_kehadiran ch
             INNER JOIN mahasiswa m ON ch.id_mahasiswa = m.id
             WHERE ch.id_sesi = ?
             ORDER BY ch.waktu_scan DESC",
            [$sessionId]
        );
    }

    public function getStudentAttendance($studentId, $courseId)
    {
        return $this->db->fetchAll(
            "SELECT ch.*, sh.waktu_mulai, sh.waktu_selesai FROM catatan_kehadiran ch
             INNER JOIN sesi_kehadiran sh ON ch.id_sesi = sh.id
             WHERE ch.id_mahasiswa = ? AND sh.id_matakuliah = ?
             ORDER BY sh.waktu_mulai DESC",
            [$studentId, $courseId]
        );
    }

    public function getAttendanceStats($studentId, $courseId)
    {
        $stats = $this->db->fetch(
            "SELECT 
                COUNT(*) as total_sessions,
                SUM(CASE WHEN ch.attended = 1 THEN 1 ELSE 0 END) as attended_count,
                SUM(CASE WHEN ch.attended = 0 THEN 1 ELSE 0 END) as absent_count
             FROM sesi_kehadiran sh
             LEFT JOIN catatan_kehadiran ch ON sh.id = ch.id_sesi AND ch.id_mahasiswa = ?
             WHERE sh.id_matakuliah = ? AND sh.status = 'selesai'",
            [$studentId, $courseId]
        );

        return $stats;
    }
}
