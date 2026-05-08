<?php
require_once __DIR__ . '/../../core/Database.php';

class RefundModel
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function getTripsForOrganizer(int $userId): array
    {
        $result = $this->db->select("
            SELECT t.id, t.trip_name, t.destination
            FROM trips t
            JOIN trip_members tm ON tm.trip_id = t.id
            WHERE tm.user_id = $userId AND tm.role = 'leader'
            ORDER BY t.start_date DESC
        ");
        return $result ?: [];
    }

    public function getExpensesForTrip(int $tripId): array
    {
        $result = $this->db->select("
            SELECT e.expense_id, e.amount, e.category, e.created_at,
                   u.name AS paid_by_name
            FROM expenses e
            JOIN trip_members tm ON tm.id = e.paid_by_member_id
            JOIN users u ON u.id = tm.user_id
            WHERE e.trip_id = $tripId
            ORDER BY e.created_at DESC
        ");
        return $result ?: [];
    }

    public function getMembersForTrip(int $tripId): array
    {
        $result = $this->db->select("
            SELECT tm.id AS member_id, u.name
            FROM trip_members tm
            JOIN users u ON u.id = tm.user_id
            WHERE tm.trip_id = $tripId
        ");
        return $result ?: [];
    }

    public function getRefundsForTrip(int $tripId): array
    {
        $result = $this->db->select("
            SELECT r.refund_id, r.amount, r.distributed,
                   GROUP_CONCAT(u.name, ' (', rs.amount, ')' ORDER BY u.name SEPARATOR ', ') AS splits_summary
            FROM refunds r
            LEFT JOIN refund_splits rs ON rs.refund_id = r.refund_id
            LEFT JOIN trip_members tm ON tm.id = rs.member_id
            LEFT JOIN users u ON u.id = tm.user_id
            WHERE r.trip_id = $tripId
            GROUP BY r.refund_id
            ORDER BY r.refund_id DESC
        ");
        return $result ?: [];
    }

    public function createRefund(int $tripId, float $amount, array $members, string $splitType, array $customAmounts = []): array
    {
        $conn = Database::getInstance()->getConnection();
        mysqli_begin_transaction($conn);

        try {
            $refundId = $this->db->insert("
                INSERT INTO refunds (trip_id, amount, distributed)
                VALUES ($tripId, $amount, 1)
            ");

            if (!$refundId) {
                mysqli_rollback($conn);
                return ['success' => false, 'message' => 'Failed to insert refund.'];
            }

            $n = count($members);

            if ($splitType === 'equal' && $n > 0) {
                $share = round($amount / $n, 2);
                $remainder = round($amount - ($share * $n), 2);

                foreach ($members as $i => $m) {
                    $thisShare = ($i === 0) ? $share + $remainder : $share;
                    $mid = (int) $m['member_id'];
                    $this->db->insert("
                        INSERT INTO refund_splits (refund_id, member_id, amount)
                        VALUES ($refundId, $mid, $thisShare)
                    ");
                }

            } elseif ($splitType === 'custom') {
                $totalCustom = array_sum($customAmounts);

                if (round($totalCustom, 2) != round($amount, 2)) {
                    mysqli_rollback($conn);
                    return [
                        'success' => false,
                        'message' => 'Custom amounts must add up to $' . number_format($amount, 2)
                            . '. Got: $' . number_format($totalCustom, 2),
                    ];
                }

                foreach ($members as $m) {
                    $mid = (int) $m['member_id'];
                    $amt = (float) ($customAmounts[$mid] ?? 0);
                    if ($amt > 0) {
                        $this->db->insert("
                            INSERT INTO refund_splits (refund_id, member_id, amount)
                            VALUES ($refundId, $mid, $amt)
                        ");
                    }
                }
            }

            mysqli_commit($conn);
            return ['success' => true, 'refund_id' => $refundId, 'message' => ''];

        } catch (Exception $e) {
            mysqli_rollback($conn);
            return ['success' => false, 'message' => 'Error: ' . $e->getMessage()];
        }
    }
}