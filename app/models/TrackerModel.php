<?php

require_once __DIR__ . '/../../core/Database.php';

class TrackerModel
{
    private $db;

    public function __construct()
    {
        // استخدام Singleton الصحيح
        $this->db = Database::getInstance()->getConnection();
    }

    // ── Get All Trips ─────────────────────────────────────────
    public function getTrips()
    {
        $sql = "
            SELECT id, trip_name, destination
            FROM trips
            ORDER BY start_date DESC
        ";

        $result = $this->db->query($sql);

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // ── Get Tracker Tasks ────────────────────────────────────
    public function getItems($tripId)
    {
        $tripId = (int) $tripId;

        $sql = "
            SELECT id, title, created_at
            FROM tracker_items
            WHERE trip_id = $tripId
            ORDER BY created_at DESC
        ";

        $result = $this->db->query($sql);

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // ── Add Task ─────────────────────────────────────────────
    public function addItem($tripId, $title)
    {
        $tripId = (int) $tripId;
        $title = $this->db->real_escape_string($title);

        $sql = "
            INSERT INTO tracker_items (trip_id, title)
            VALUES ($tripId, '$title')
        ";

        return $this->db->query($sql);
    }

    // ── Delete Task ──────────────────────────────────────────
    public function deleteItem($id)
    {
        $id = (int) $id;

        $sql = "
            DELETE FROM tracker_items
            WHERE id = $id
        ";

        return $this->db->query($sql);
    }
}