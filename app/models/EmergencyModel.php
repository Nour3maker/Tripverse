<?php
// ============================================================
// app/models/EmergencyModel.php
// ============================================================
require_once __DIR__ . '/../../core/Database.php';

class EmergencyModel
{
    private mysqli $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    // ── Trip + members + activities + contacts ────────────────
    public function getTripData(int $tripId): array|false
    {
        $trip = $this->db->query(
            "SELECT * FROM trips WHERE id = $tripId"
        )->fetch_assoc();

        if (!$trip)
            return false;

        // Members
        $res = $this->db->query("
            SELECT tm.id AS member_id, tm.role, u.name, u.email
            FROM trip_members tm
            JOIN users u ON u.id = tm.user_id
            WHERE tm.trip_id = $tripId
        ");
        $members = [];
        while ($row = $res->fetch_assoc())
            $members[] = $row;

        // Active itinerary version
        $itinerary = $this->db->query("
            SELECT iv.version_id, iv.version_number
            FROM itineraries i
            JOIN itinerary_versions iv ON iv.version_id = i.current_version_id
            WHERE i.trip_id = $tripId AND iv.is_active = 1
            LIMIT 1
        ")->fetch_assoc();

        // Confirmed activities
        $activities = [];
        if ($itinerary) {
            $vid = (int) $itinerary['version_id'];
            $actRes = $this->db->query("
                SELECT * FROM activities
                WHERE version_id = $vid AND status = 'confirmed'
                ORDER BY start_time ASC
            ");
            while ($row = $actRes->fetch_assoc())
                $activities[] = $row;
        }

        // Emergency contacts
        $contacts = $this->getContactsByTrip($tripId);

        return compact('trip', 'members', 'activities', 'contacts', 'itinerary');
    }

    // ── Emergency contacts ────────────────────────────────────
    public function getContactsByTrip(int $tripId): array
    {
        $res = $this->db->query("
            SELECT ec.*, tm.id AS member_id, u.name AS member_name
            FROM emergency_contacts ec
            JOIN trip_members tm ON tm.id = ec.member_id
            JOIN users u ON u.id = tm.user_id
            WHERE tm.trip_id = $tripId
            ORDER BY ec.contact_id DESC
        ");
        $contacts = [];
        while ($row = $res->fetch_assoc())
            $contacts[] = $row;
        return $contacts;
    }

    public function addContact(int $memberId, string $name, string $phone, string $email): int|false
    {
        $name = $this->db->real_escape_string($name);
        $phone = $this->db->real_escape_string($phone);
        $email = $this->db->real_escape_string($email);

        $this->db->query("
            INSERT INTO emergency_contacts (member_id, name, phone, email)
            VALUES ($memberId, '$name', '$phone', '$email')
        ");

        return $this->db->affected_rows > 0 ? $this->db->insert_id : false;
    }

    public function deleteContact(int $contactId): bool
    {
        $this->db->query("DELETE FROM emergency_contacts WHERE contact_id = $contactId");
        return $this->db->affected_rows > 0;
    }

    // ── Broadcast ─────────────────────────────────────────────
    public function countContacts(int $tripId): int
    {
        return (int) $this->db->query("
            SELECT COUNT(*) AS cnt
            FROM emergency_contacts ec
            JOIN trip_members tm ON tm.id = ec.member_id
            WHERE tm.trip_id = $tripId
        ")->fetch_assoc()['cnt'];
    }

    public function countConfirmedActivities(int $tripId): int
    {
        return (int) $this->db->query("
            SELECT COUNT(*) AS cnt
            FROM activities a
            JOIN itinerary_versions iv ON iv.version_id = a.version_id
            JOIN itineraries i ON i.itinerary_id = iv.itinerary_id
            WHERE i.trip_id = $tripId AND a.status = 'confirmed' AND iv.is_active = 1
        ")->fetch_assoc()['cnt'];
    }

    public function getContactsForBroadcast(int $tripId): array
    {
        $res = $this->db->query("
            SELECT ec.name, ec.phone, ec.email
            FROM emergency_contacts ec
            JOIN trip_members tm ON tm.id = ec.member_id
            WHERE tm.trip_id = $tripId
        ");
        $list = [];
        while ($row = $res->fetch_assoc())
            $list[] = $row;
        return $list;
    }

    public function logBroadcast(int $tripId, int|null $memberId, int $contactCount): void
    {
        $mid = $memberId ?? 'NULL';
        // Best-effort — table may not exist yet
        @$this->db->query("
            INSERT INTO emergency_broadcast_log (trip_id, triggered_by_member_id, contact_count, broadcast_at)
            VALUES ($tripId, $mid, $contactCount, NOW())
        ");
    }

    // ── Audit log ─────────────────────────────────────────────
    public function getAuditLog(int $tripId): array
    {
        $res = @$this->db->query("
            SELECT ebl.*, u.name AS organizer_name
            FROM emergency_broadcast_log ebl
            LEFT JOIN trip_members tm ON tm.id = ebl.triggered_by_member_id
            LEFT JOIN users u ON u.id = tm.user_id
            WHERE ebl.trip_id = $tripId
            ORDER BY ebl.broadcast_at DESC
            LIMIT 10
        ");
        $logs = [];
        if ($res)
            while ($row = $res->fetch_assoc())
                $logs[] = $row;
        return $logs;
    }
}