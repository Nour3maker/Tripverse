<?php

class HealthModel
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    // ── Check if a meal activity is currently active for a trip ──────────────
    public function getActiveMealActivity(int $tripId): ?array
    {
        $now = date('Y-m-d H:i:s');
        $result = $this->db->query("
            SELECT a.activity_id, a.title, a.location, a.start_time, a.end_time
            FROM activities a
            JOIN itinerary_versions iv ON a.version_id = iv.version_id
            JOIN itineraries i ON iv.itinerary_id = i.itinerary_id
            WHERE i.trip_id = $tripId
              AND iv.is_active = 1
              AND a.status = 'confirmed'
              AND a.category = 'meal'
              AND a.start_time <= '$now'
              AND a.end_time >= '$now'
            LIMIT 1
        ");
        if (!$result)
            return null;
        $row = $result->fetch_assoc();
        return $row ?: null;
    }

    // ── Get all members + their health profiles for a trip ───────────────────
    public function getMembersWithProfiles(int $tripId): array
    {
        $result = $this->db->query("
            SELECT
                tm.id        AS member_id,
                tm.role,
                u.name,
                u.email,
                hp.id        AS profile_id,
                hp.allergies,
                hp.notes
            FROM trip_members tm
            JOIN users u ON tm.user_id = u.id
            LEFT JOIN health_profiles hp ON hp.member_id = tm.id
            WHERE tm.trip_id = $tripId
            ORDER BY tm.role DESC, u.name ASC
        ");
        if (!$result)
            return [];
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // ── Get a single member's health profile ─────────────────────────────────
    public function getProfileByMember(int $memberId): ?array
    {
        $result = $this->db->query("
            SELECT hp.*, tm.role, u.name
            FROM health_profiles hp
            JOIN trip_members tm ON hp.member_id = tm.id
            JOIN users u ON tm.user_id = u.id
            WHERE hp.member_id = $memberId
        ");
        if (!$result)
            return null;
        $row = $result->fetch_assoc();
        return $row ?: null;
    }

    // ── Upsert a health profile ───────────────────────────────────────────────
    public function saveProfile(int $memberId, ?string $allergies, ?string $notes): bool
    {
        $allergies = $this->db->real_escape_string($allergies ?? '');
        $notes = $this->db->real_escape_string($notes ?? '');
        return (bool) $this->db->query("
            INSERT INTO health_profiles (member_id, allergies, notes)
            VALUES ($memberId, '$allergies', '$notes')
            ON DUPLICATE KEY UPDATE
                allergies = VALUES(allergies),
                notes     = VALUES(notes)
        ");
    }

    // ── Delete a health profile ───────────────────────────────────────────────
    public function deleteProfile(int $memberId): bool
    {
        return (bool) $this->db->query("DELETE FROM health_profiles WHERE member_id = $memberId");
    }

    // ── Check if a trip member exists ─────────────────────────────────────────
    public function memberExists(int $memberId): bool
    {
        $result = $this->db->query("SELECT id FROM trip_members WHERE id = $memberId");
        return $result && $result->num_rows > 0;
    }

    // ── Get trips for the logged-in user ──────────────────────────────────────
    public function getTripsByUser(int $userId): array
    {
        $result = $this->db->query("
            SELECT t.id, t.trip_name, t.destination, t.start_date, t.end_date
            FROM trips t
            JOIN trip_members tm ON tm.trip_id = t.id
            WHERE tm.user_id = $userId
            ORDER BY t.start_date DESC
        ");
        if (!$result)
            return [];
        return $result->fetch_all(MYSQLI_ASSOC);
    }
}