<?php

require_once __DIR__. '/../../core/Database.php';

class Trip
{
    private $db;


    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function create(array $data)
    {
        // if (empty($data['trip_name']) || empty($data['destination'])) {
        //     throw new Exception("Trip name and destination are required.");
        // }

        // if ($data['end_date'] <= $data['start_date']) {
        //     throw new Exception("End date must be after start date.");
        // }

        $trip_name   = $data['trip_name'];
        $destination = $data['destination'];
        $start_date  = $data['start_date'];
        $end_date    = $data['end_date'];
        $budget      = floatval($data['budget']);
        $created_by  = intval($data['created_by']);
        $image       = $data['image'] ?? null;
        // $companions  = $data['companions'] ?? null;

        $image_val      = $image ? "'$image'" : "NULL";
        //$companions_val = $companions ? "'$companions'" : "NULL";

        $trip_id = $this->db->insert("
            INSERT INTO trips 
            (trip_name, destination, start_date, end_date, budget, created_by, image, created_at)
            VALUES 
            ('$trip_name', '$destination', '$start_date', '$end_date', $budget, $created_by, $image_val, NOW())
        ");

        if ($trip_id) {
            $this->db->insert("
                INSERT INTO trip_members (trip_id, user_id, role, created_at)
                VALUES ($trip_id, $created_by, 'leader', NOW())
            ");
        }

        return $trip_id;
    }

    public function getByUser($user_id)
    {
        $user_id = intval($user_id);
        return $this->db->select("
            SELECT * FROM trips 
            WHERE created_by = $user_id 
            ORDER BY created_at DESC
        ");
    }

    public function countUpcoming($user_id)
    {
        $user_id = intval($user_id);
        $res = $this->db->select("
            SELECT COUNT(*) as cnt 
            FROM trips 
            WHERE created_by = $user_id AND start_date > CURDATE()
        ");

        return $res ? (int)$res[0]['cnt'] : 0;
    }

    public function countAll($user_id)
    {
        $user_id = intval($user_id);
        $res = $this->db->select("
            SELECT COUNT(*) as cnt 
            FROM trips 
            WHERE created_by = $user_id
        ");

        return $res ? (int)$res[0]['cnt'] : 0;
    }
}