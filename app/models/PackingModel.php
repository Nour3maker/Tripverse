<?php

require_once __DIR__ . '/../../core/Database.php';

class PackingModel
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    // ───────────── Trip ─────────────
    public function getTripById(int $tripId): array|false
    {
        $stmt = $this->db->prepare("SELECT * FROM trips WHERE id = ?");
        $stmt->bind_param("i", $tripId);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function getTripMember(int $userId, int $tripId): array|false
    {
        $stmt = $this->db->prepare("
            SELECT u.id AS user_id, u.name, tm.role, tm.id AS member_id
            FROM users u
            JOIN trip_members tm ON tm.user_id = u.id
            WHERE u.id = ? AND tm.trip_id = ?
        ");
        $stmt->bind_param("ii", $userId, $tripId);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    // ───────────── Activities ─────────────
    public function getConfirmedActivities(int $tripId): array
    {
        $stmt = $this->db->prepare("
            SELECT a.*
            FROM activities a
            JOIN itinerary_versions iv ON iv.version_id = a.version_id
            JOIN itineraries i ON i.itinerary_id = iv.itinerary_id
            WHERE i.trip_id = ? AND a.status = 'confirmed'
            ORDER BY a.start_time ASC
        ");
        $stmt->bind_param("i", $tripId);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    // ───────────── Packing Items ─────────────
    public function getPackingItems(int $tripId, int $memberId): array
    {
        $stmt = $this->db->prepare("
            SELECT pi.*,
                   CASE WHEN pa.id IS NOT NULL THEN 1 ELSE 0 END AS is_packed
            FROM packing_items pi
            LEFT JOIN packing_assignments pa
                ON pa.item_id = pi.item_id AND pa.member_id = ?
            WHERE pi.trip_id = ?
            ORDER BY pi.suggested DESC, pi.item_id ASC
        ");
        $stmt->bind_param("ii", $memberId, $tripId);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function addItem(int $tripId, string $name, int $suggested = 0): int
    {
        $stmt = $this->db->prepare("
            INSERT INTO packing_items (trip_id, name, suggested)
            VALUES (?, ?, ?)
        ");
        $stmt->bind_param("isi", $tripId, $name, $suggested);
        $stmt->execute();
        return $stmt->insert_id;
    }

    public function deleteItem(int $itemId): bool
    {
        $stmt1 = $this->db->prepare("DELETE FROM packing_assignments WHERE item_id = ?");
        $stmt1->bind_param("i", $itemId);
        $stmt1->execute();

        $stmt2 = $this->db->prepare("DELETE FROM packing_items WHERE item_id = ?");
        $stmt2->bind_param("i", $itemId);
        $stmt2->execute();
        return $stmt2->affected_rows > 0;
    }

    public function togglePack(int $itemId, int $memberId): bool
    {
        // member_id في packing_assignments بيreference على trip_members.id
        $stmt = $this->db->prepare("
            SELECT id FROM packing_assignments
            WHERE item_id = ? AND member_id = ?
        ");
        $stmt->bind_param("ii", $itemId, $memberId);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            // موجود → احذفه (unpack)
            $del = $this->db->prepare("
                DELETE FROM packing_assignments
                WHERE item_id = ? AND member_id = ?
            ");
            $del->bind_param("ii", $itemId, $memberId);
            $del->execute();
            return false;
        }

        // مش موجود → أضفه (pack)
        $ins = $this->db->prepare("
            INSERT INTO packing_assignments (item_id, member_id)
            VALUES (?, ?)
        ");
        $ins->bind_param("ii", $itemId, $memberId);
        $ins->execute();
        return true;
    }

    // ───────────── Suggestions ─────────────
    public function generateSuggestedItems(int $tripId): int
    {
        // جيب الـ categories من الـ activities الـ confirmed للـ trip دي
        $activities = $this->getConfirmedActivities($tripId);
        $types = array_unique(array_filter(array_column($activities, 'category')));

        $suggestedMap = [
            'hiking' => [
                'Hiking Boots',
                'Trekking Poles',
                'Moisture-wick Socks',
                'Trail Snacks',
                'First Aid Kit',
                'Headlamp',
            ],
            'swimming' => [
                'Swimwear',
                'Sunscreen SPF 50+',
                'Beach Towel',
                'Waterproof Bag',
                'Flip Flops',
                'Snorkel Mask',
            ],
            'sightseeing' => [
                'Comfortable Shoes',
                'Camera',
                'Portable Charger',
                'Sunglasses',
                'Light Jacket',
                'Guidebook',
            ],
        ];

        $essentials = [
            'Passport',
            'Travel Insurance Docs',
            'Medications',
            'Phone + Charger',
            'Cash / Card',
        ];

        $inserted = 0;

        // الأساسيات
        foreach ($essentials as $item) {
            if ($this->itemNotExists($tripId, $item)) {
                $this->addItem($tripId, $item, 1);
                $inserted++;
            }
        }

        // بناءً على الـ activities
        foreach ($types as $type) {
            $typeLower = strtolower($type);
            if (isset($suggestedMap[$typeLower])) {
                foreach ($suggestedMap[$typeLower] as $item) {
                    if ($this->itemNotExists($tripId, $item)) {
                        $this->addItem($tripId, $item, 1);
                        $inserted++;
                    }
                }
            }
        }

        return $inserted;
    }

    // ───────────── Helper ─────────────
    private function itemNotExists(int $tripId, string $name): bool
    {
        $stmt = $this->db->prepare("
            SELECT item_id FROM packing_items
            WHERE trip_id = ? AND name = ?
        ");
        $stmt->bind_param("is", $tripId, $name);
        $stmt->execute();
        return $stmt->get_result()->num_rows === 0;
    }

    public function getFirstTripForUser(int $userId): array|false
    {
        $stmt = $this->db->prepare("
            SELECT t.id FROM trips t
            JOIN trip_members tm ON tm.trip_id = t.id
            WHERE tm.user_id = ?
            ORDER BY t.created_at DESC
            LIMIT 1
        ");
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }
}