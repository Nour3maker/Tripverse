<?php
require_once __DIR__ . '/../../core/Database.php';
require_once __DIR__ . '/../models/PackingModel.php';

class PackingController
{
    private PackingModel $model;
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
        $this->model = new PackingModel($this->db);
    }

    public function handleRequest(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['user_id'])) {
            header('Location: /Tripverse/app/views/auth/login.php');
            exit;
        }

        $userId = (int) $_SESSION['user_id'];
        $tripId = (int) ($_GET['trip_id'] ?? 0);

        // لو مفيش trip_id، جيب أول trip للـ user ده
        if (!$tripId) {
            $result = $this->model->getFirstTripForUser($userId);
            if (!$result) {
                $this->abort('No trips available.');
            }
            $tripId = (int) $result['id'];
        }

        $trip = $this->model->getTripById($tripId);
        $currentMember = $this->model->getTripMember($userId, $tripId);

        // تأكد إن الـ trip موجودة وإن اليوزر عضو فيها
        if (!$trip || !$currentMember) {
            $this->abort('Trip access denied or not found.');
        }

        // معالجة طلبات AJAX
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
            header('Content-Type: application/json');
            $this->handleAjax($tripId, (int) $currentMember['member_id']);
            exit;
        }

        // جلب البيانات للعرض
        $packingItems = $this->model->getPackingItems($tripId, (int) $currentMember['member_id']);
        $totalItems = count($packingItems);
        $packedItems = count(array_filter($packingItems, fn($i) => $i['is_packed']));
        $pct = $totalItems > 0 ? round(($packedItems / $totalItems) * 100) : 0;

        require_once __DIR__ . '/../views/packing/packing.php';
    }

    private function handleAjax(int $tripId, int $memberId): void
    {
        $action = $_POST['action'] ?? '';

        switch ($action) {
            case 'add_item':
                $name = trim($_POST['name'] ?? '');
                if (!$name) {
                    echo json_encode(['success' => false, 'error' => 'Name is required']);
                    return;
                }
                $id = $this->model->addItem($tripId, $name);
                echo json_encode(['success' => true, 'item_id' => $id, 'name' => $name]);
                break;

            case 'toggle_pack':
                $itemId = (int) ($_POST['item_id'] ?? 0);
                if (!$itemId) {
                    echo json_encode(['success' => false, 'error' => 'Invalid item']);
                    return;
                }
                $status = $this->model->togglePack($itemId, $memberId);
                echo json_encode(['success' => true, 'packed' => $status]);
                break;

            case 'delete_item':
                $itemId = (int) ($_POST['item_id'] ?? 0);
                if (!$itemId) {
                    echo json_encode(['success' => false, 'error' => 'Invalid item']);
                    return;
                }
                $deleted = $this->model->deleteItem($itemId);
                echo json_encode(['success' => $deleted]);
                break;

            case 'generate':
                // generateSuggestedItems بتجيب الـ activities من الداتابيز بنفسها
                $count = $this->model->generateSuggestedItems($tripId);
                echo json_encode(['success' => true, 'inserted' => $count]);
                break;

            default:
                echo json_encode(['success' => false, 'error' => 'Unknown action']);
        }
    }

    private function abort(string $msg): never
    {
        http_response_code(403);
        die($msg);
    }
}

$controller = new PackingController();
$controller->handleRequest();