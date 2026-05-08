<?php
// ============================================================
// app/controllers/DocumentController.php
// ============================================================
require_once __DIR__ . '/../../core/Database.php';
require_once __DIR__ . '/../models/DocumentModel.php';

class DocumentController
{
    private DocumentModel $model;

    public function __construct()
    {
        $this->model = new DocumentModel();
    }

    // ── الصفحة الرئيسية ──
    public function index(): void
    {
        if (!isset($_SESSION['user_id'])) {
            header('Location: /Tripverse/app/views/auth/login.php');
            exit;
        }

        $userId      = (int) $_SESSION['user_id'];
        $tripId      = (int) ($_SESSION['trip_id'] ?? 1);
        $memberData  = $this->model->getMember($tripId, $userId);
        $isLeader    = $memberData && $memberData['role'] === 'leader';
        $currentRole = $memberData['role'] ?? 'member';
        $user_name   = $_SESSION['user_name'] ?? 'User';

        // Pass variables to the view
        require_once __DIR__ . '/../views/documents.php';
    }

    // ── AJAX: جلب الوثائق ──
    public function getDocuments(): void
    {
        header('Content-Type: application/json');

        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['success' => false, 'message' => 'Not authenticated']);
            exit;
        }

        $userId   = (int) $_SESSION['user_id'];
        $tripId   = (int) ($_SESSION['trip_id'] ?? 1);
        $member   = $this->model->getMember($tripId, $userId);

        if (!$member) {
            echo json_encode(['success' => false, 'message' => 'Not a trip member']);
            exit;
        }

        $memberId = (int) $member['id'];
        $isLeader = $member['role'] === 'leader';
        $result   = [];

        foreach ($this->model->getByTrip($tripId) as $doc) {
            if ($this->canView($doc, $memberId, $isLeader)) {
                $doc['is_mine'] = ((int) $doc['owner_member_id'] === $memberId);
                $result[] = $doc;
            }
        }

        echo json_encode([
            'success'   => true,
            'documents' => $result,
            'is_leader' => $isLeader,
            'member_id' => $memberId,
        ]);
        exit;
    }

    // ── AJAX: رفع وثيقة ──
    public function upload(): void
    {
        header('Content-Type: application/json');

        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['success' => false, 'message' => 'Not authenticated']);
            exit;
        }
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_FILES['document'])) {
            echo json_encode(['success' => false, 'message' => 'Invalid request']);
            exit;
        }

        $userId  = (int) $_SESSION['user_id'];
        $tripId  = (int) ($_SESSION['trip_id'] ?? 1);
        $member  = $this->model->getMember($tripId, $userId);

        if (!$member) {
            echo json_encode(['success' => false, 'message' => 'Not a trip member']);
            exit;
        }

        $memberId   = (int) $member['id'];
        $file       = $_FILES['document'];
        $type       = in_array($_POST['type'] ?? '', ['passport', 'ticket', 'other'])
                        ? $_POST['type'] : 'other';
        $visibility = in_array($_POST['visibility'] ?? '', ['private', 'leader', 'group'])
                        ? $_POST['visibility'] : 'private';

        // Validate MIME (server-side)
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime  = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);

        $allowed = ['image/jpeg', 'image/png', 'image/gif', 'application/pdf'];
        if (!in_array($mime, $allowed)) {
            echo json_encode(['success' => false, 'message' => 'Only images and PDFs allowed.']);
            exit;
        }
        if ($file['size'] > 5 * 1024 * 1024) {
            echo json_encode(['success' => false, 'message' => 'File too large. Max 5MB.']);
            exit;
        }

        // Save file — path relative to project root
        $uploadDir = __DIR__ . '/../../uploads/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $ext      = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $filename = uniqid('doc_', true) . '.' . $ext;
        $filePath = 'uploads/' . $filename;          // stored in DB

        if (!move_uploaded_file($file['tmp_name'], $uploadDir . $filename)) {
            echo json_encode(['success' => false, 'message' => 'Failed to save file.']);
            exit;
        }

        $docId = $this->model->create($tripId, $memberId, $filePath, $type, $visibility);
        echo json_encode(
            $docId
                ? ['success' => true,  'message' => 'Document uploaded!', 'document_id' => $docId]
                : ['success' => false, 'message' => 'Database error.']
        );
        exit;
    }

    // ── AJAX: حذف وثيقة ──
    public function delete(): void
    {
        header('Content-Type: application/json');

        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['success' => false, 'message' => 'Not authenticated']);
            exit;
        }

        $userId  = (int) $_SESSION['user_id'];
        $tripId  = (int) ($_SESSION['trip_id'] ?? 1);
        $member  = $this->model->getMember($tripId, $userId);

        if (!$member) {
            echo json_encode(['success' => false, 'message' => 'Not a trip member']);
            exit;
        }

        $memberId = (int) $member['id'];
        $isLeader = $member['role'] === 'leader';

        $body  = json_decode(file_get_contents('php://input'), true) ?? [];
        $docId = (int) ($body['document_id'] ?? $_POST['document_id'] ?? 0);

        if (!$docId) {
            echo json_encode(['success' => false, 'message' => 'Invalid document ID']);
            exit;
        }

        $doc = $this->model->getById($docId, $tripId);
        if (!$doc) {
            echo json_encode(['success' => false, 'message' => 'Document not found']);
            exit;
        }
        if ((int) $doc['owner_member_id'] !== $memberId && !$isLeader) {
            echo json_encode(['success' => false, 'message' => 'Permission denied']);
            exit;
        }

        // Delete physical file
        $fp = __DIR__ . '/../../' . $doc['file_path'];
        if (file_exists($fp)) {
            unlink($fp);
        }

        echo json_encode(
            $this->model->delete($docId)
                ? ['success' => true,  'message' => 'Document deleted']
                : ['success' => false, 'message' => 'Delete failed']
        );
        exit;
    }

    // ── Helper: هل يمكن للعضو رؤية الوثيقة؟ ──
    private function canView(array $doc, int $memberId, bool $isLeader): bool
    {
        $vis     = $doc['visibility'];
        $isMine  = ((int) $doc['owner_member_id'] === $memberId);

        if ($vis === 'group')                      return true;   // الكل يشوفها
        if ($isMine)                               return true;   // صاحبها دايماً يشوفها
        if ($vis === 'leader' && $isLeader)        return true;   // leader-only
        
        return false;
    }
}