<?php
// ============================================================
// app/controllers/EmergencyController.php
// ============================================================
require_once __DIR__ . '/../../core/Database.php';
require_once __DIR__ . '/../models/EmergencyModel.php';

class EmergencyController
{
    private EmergencyModel $model;

    public function __construct()
    {
        $this->model = new EmergencyModel();
    }

    // ── AJAX: جلب بيانات الرحلة كاملة ───────────────────────
    public function getTripData(): void
    {
        header('Content-Type: application/json');

        $tripId = (int) ($_GET['trip_id'] ?? $_SESSION['trip_id'] ?? 1);
        $data = $this->model->getTripData($tripId);

        if (!$data) {
            echo json_encode(['success' => false, 'message' => 'Trip not found']);
            exit;
        }

        echo json_encode(['success' => true, ...$data]);
        exit;
    }

    // ── AJAX: جلب جهات الاتصال ───────────────────────────────
    public function getEmergencyContacts(): void
    {
        header('Content-Type: application/json');

        $tripId = (int) ($_GET['trip_id'] ?? $_SESSION['trip_id'] ?? 1);
        $contacts = $this->model->getContactsByTrip($tripId);

        echo json_encode(['success' => true, 'contacts' => $contacts]);
        exit;
    }

    // ── AJAX: إضافة جهة اتصال ────────────────────────────────
    public function addEmergencyContact(): void
    {
        header('Content-Type: application/json');

        $body = json_decode(file_get_contents('php://input'), true) ?? $_POST;

        $memberId = (int) ($body['member_id'] ?? 0);
        $name = trim($body['name'] ?? '');
        $phone = trim($body['phone'] ?? '');
        $email = trim($body['email'] ?? '');

        if (!$memberId || !$name) {
            echo json_encode(['success' => false, 'message' => 'Member and contact name are required']);
            exit;
        }

        $id = $this->model->addContact($memberId, $name, $phone, $email);

        echo json_encode(
            $id
            ? ['success' => true, 'message' => 'Emergency contact added', 'id' => $id]
            : ['success' => false, 'message' => 'Failed to add contact']
        );
        exit;
    }

    // ── AJAX: حذف جهة اتصال ──────────────────────────────────
    public function deleteEmergencyContact(): void
    {
        header('Content-Type: application/json');

        $body = json_decode(file_get_contents('php://input'), true) ?? $_POST;
        $contactId = (int) ($body['contact_id'] ?? 0);

        if (!$contactId) {
            echo json_encode(['success' => false, 'message' => 'Contact ID required']);
            exit;
        }

        $ok = $this->model->deleteContact($contactId);
        echo json_encode(['success' => $ok, 'message' => $ok ? 'Contact deleted' : 'Delete failed']);
        exit;
    }

    // ── AJAX: إرسال البث الطارئ ───────────────────────────────
    public function broadcast(): void
    {
        header('Content-Type: application/json');

        $body = json_decode(file_get_contents('php://input'), true) ?? $_POST;
        $tripId = (int) ($body['trip_id'] ?? $_SESSION['trip_id'] ?? 1);
        $memberId = ($body['organizer_member_id'] ?? null) ? (int) $body['organizer_member_id'] : null;

        // تحقق من وجود جهات اتصال
        if ($this->model->countContacts($tripId) === 0) {
            echo json_encode([
                'success' => false,
                'message' => 'NO_CONTACTS',
                'detail' => 'No emergency contacts registered. Please add at least one before broadcasting.',
            ]);
            exit;
        }

        // تحقق من وجود أنشطة مؤكدة
        if ($this->model->countConfirmedActivities($tripId) === 0) {
            echo json_encode([
                'success' => false,
                'message' => 'NO_ACTIVITIES',
                'detail' => 'No confirmed activities found in the itinerary.',
            ]);
            exit;
        }

        $notified = $this->model->getContactsForBroadcast($tripId);
        $count = count($notified);

        $this->model->logBroadcast($tripId, $memberId, $count);

        echo json_encode([
            'success' => true,
            'message' => 'BROADCAST_SENT',
            'contacts_notified' => $notified,
            'contact_count' => $count,
            'timestamp' => date('Y-m-d H:i:s'),
            'detail' => "Emergency broadcast sent to $count contact(s). Full itinerary and member locations have been shared.",
        ]);
        exit;
    }

    // ── AJAX: سجل العمليات ───────────────────────────────────
    public function getAuditLog(): void
    {
        header('Content-Type: application/json');

        $tripId = (int) ($_GET['trip_id'] ?? $_SESSION['trip_id'] ?? 1);
        $logs = $this->model->getAuditLog($tripId);

        echo json_encode(['success' => true, 'logs' => $logs]);
        exit;
    }
}