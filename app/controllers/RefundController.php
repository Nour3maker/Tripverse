<?php
// ============================================================
// app/controllers/RefundController.php
// ============================================================
require_once __DIR__ . '/../../core/Database.php';
require_once __DIR__ . '/../models/RefundModel.php';

class RefundController
{
    private RefundModel $model;

    public function __construct()
    {
        $this->model = new RefundModel();
    }

    // ── Main page (GET + POST handler) ────────────────────────
    public function index(): void
    {
        if (!isset($_SESSION['user_id'])) {
            header('Location: /Tripverse/app/views/auth/login.php');
            exit;
        }

        $userId = (int) $_SESSION['user_id'];
        $trips = $this->model->getTripsForOrganizer($userId);

        $selectedTripId = isset($_GET['trip_id'])
            ? (int) $_GET['trip_id']
            : ($trips[0]['id'] ?? null);

        $expenses = $members = $refunds = [];
        if ($selectedTripId) {
            $expenses = $this->model->getExpensesForTrip($selectedTripId);
            $members = $this->model->getMembersForTrip($selectedTripId);
            $refunds = $this->model->getRefundsForTrip($selectedTripId);
        }

        $successMsg = '';
        $errorMsg = '';

        // ── Handle POST ───────────────────────────────────────
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_refund'])) {
            $result = $this->handleSubmit($expenses, $members);

            if ($result['success']) {
                $successMsg = $result['message'];
                $selectedTripId = $result['trip_id'];
                // Refresh data after successful insert
                $expenses = $this->model->getExpensesForTrip($selectedTripId);
                $refunds = $this->model->getRefundsForTrip($selectedTripId);
                $members = $this->model->getMembersForTrip($selectedTripId);
            } else {
                $errorMsg = $result['message'];
            }
        }

        $viewPath = __DIR__ . '/../views/Refund.php';
        if (!defined('REFUND_VIEW_LOADED')) {
            define('REFUND_VIEW_LOADED', true);
            include $viewPath;
        }
    }

    // ── Process form submission ───────────────────────────────
    private function handleSubmit(array $expenses, array $members): array
    {
        $tripId = (int) ($_POST['trip_id'] ?? 0);
        $expenseId = (int) ($_POST['expense_id'] ?? 0);
        $refundAmt = (float) ($_POST['refund_amount'] ?? 0);
        $splitType = $_POST['split_type'] ?? 'equal';

        // Reload members/expenses for the submitted trip_id
        $expenses = $this->model->getExpensesForTrip($tripId);
        $members = $this->model->getMembersForTrip($tripId);

        // Find the original expense
        $expense = null;
        foreach ($expenses as $e) {
            if ($e['expense_id'] == $expenseId) {
                $expense = $e;
                break;
            }
        }

        // Validation
        if (!$expense) {
            return ['success' => false, 'message' => 'Selected expense not found.'];
        }
        if ($refundAmt <= 0) {
            return ['success' => false, 'message' => 'Refund amount must be greater than zero.'];
        }
        if ($refundAmt > $expense['amount']) {
            return [
                'success' => false,
                'message' => 'Refund amount ($' . number_format($refundAmt, 2)
                    . ') exceeds the original expense ($' . number_format($expense['amount'], 2)
                    . '). Please enter a valid amount.',
            ];
        }

        $customAmounts = $_POST['custom_amounts'] ?? [];
        $result = $this->model->createRefund($tripId, $refundAmt, $members, $splitType, $customAmounts);

        if ($result['success']) {
            return [
                'success' => true,
                'trip_id' => $tripId,
                'message' => 'Refund of $' . number_format($refundAmt, 2)
                    . ' has been recorded and distributed among ' . count($members) . ' member(s).',
            ];
        }

        return ['success' => false, 'message' => $result['message']];
    }
}