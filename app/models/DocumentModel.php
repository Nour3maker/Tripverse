<?php
// ============================================================
// app/models/DocumentModel.php
// ============================================================
require_once __DIR__ . '/../../core/Database.php';

class DocumentModel
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getMember(int $tripId, int $userId): array|false
    {
        $stmt = $this->db->prepare("
            SELECT tm.id, tm.role, u.name
            FROM trip_members tm
            JOIN users u ON u.id = tm.user_id
            WHERE tm.trip_id = ? AND tm.user_id = ?
        ");
        $stmt->bind_param("ii", $tripId, $userId);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function getByTrip(int $tripId): array
    {
        $stmt = $this->db->prepare("
            SELECT d.*, u.name AS owner_name
            FROM documents d
            JOIN trip_members tm ON tm.id = d.owner_member_id
            JOIN users u ON u.id = tm.user_id
            WHERE d.trip_id = ?
            ORDER BY d.created_at DESC
        ");
        $stmt->bind_param("i", $tripId);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function getById(int $docId, int $tripId): array|false
    {
        $stmt = $this->db->prepare("
            SELECT * FROM documents WHERE document_id = ? AND trip_id = ?
        ");
        $stmt->bind_param("ii", $docId, $tripId);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function create(int $tripId, int $memberId, string $filePath, string $type, string $visibility): int|false
    {
        $stmt = $this->db->prepare("
            INSERT INTO documents (trip_id, owner_member_id, file_path, type, visibility)
            VALUES (?, ?, ?, ?, ?)
        ");
        $stmt->bind_param("iisss", $tripId, $memberId, $filePath, $type, $visibility);
        $stmt->execute();
        return $stmt->affected_rows > 0 ? (int) $this->db->insert_id : false;
    }

    public function delete(int $docId): bool
    {
        $stmt = $this->db->prepare("DELETE FROM documents WHERE document_id = ?");
        $stmt->bind_param("i", $docId);
        $stmt->execute();
        return $stmt->affected_rows > 0;
    }
}