<?php

require_once __DIR__ . '/../../core/Database.php';
require_once __DIR__ . '/../models/HealthModel.php';

class HealthController
{
    private HealthModel $model;

    public function __construct()
    {
        $db = Database::getInstance()->getConnection();
        $this->model = new HealthModel($db);
    }

    public function handleRequest(): void
    {
        if (session_status() === PHP_SESSION_NONE)
            session_start();
        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
            http_response_code(204);
            exit;
        }

        $action = $_GET['action'] ?? '';
        $method = $_SERVER['REQUEST_METHOD'];

        match (true) {
            $action === 'get_health_data' && $method === 'GET' => $this->getHealthData(),
            $action === 'get_profile' && $method === 'GET' => $this->getProfile(),
            $action === 'save_profile' && in_array($method, ['POST', 'PUT']) => $this->saveProfile(),
            $action === 'delete_profile' && $method === 'DELETE' => $this->deleteProfile(),
            $action === 'get_trips' && $method === 'GET' => $this->getTrips(),
            $action === 'toggle_meal' && $method === 'POST' => $this->toggleMeal(),
            default => $this->respond(['error' => 'Unknown action or method'], 404),
        };
    }

    private function getHealthData(): void
    {
        $tripId = (int) ($_GET['trip_id'] ?? 0);
        if (!$tripId)
            $this->respond(['error' => 'trip_id required'], 400);

        $mealActivity = $this->model->getActiveMealActivity($tripId);
        $members = $this->model->getMembersWithProfiles($tripId);

        $this->respond([
            'success' => true,
            'meal_active' => $mealActivity !== null,
            'meal_activity' => $mealActivity,
            'members' => $members,
        ]);
    }

    private function getProfile(): void
    {
        $memberId = (int) ($_GET['member_id'] ?? 0);
        if (!$memberId)
            $this->respond(['error' => 'member_id required'], 400);

        $profile = $this->model->getProfileByMember($memberId);
        $this->respond(['success' => true, 'profile' => $profile]);
    }

    private function saveProfile(): void
    {
        $data = $this->body();
        $memberId = (int) ($data['member_id'] ?? 0);
        $allergies = trim($data['allergies'] ?? '');
        $notes = trim($data['notes'] ?? '');

        if (!$memberId)
            $this->respond(['error' => 'member_id required'], 400);
        if (!$this->model->memberExists($memberId))
            $this->respond(['error' => 'Member not found'], 404);

        $this->model->saveProfile($memberId, $allergies ?: null, $notes ?: null);
        $this->respond(['success' => true, 'message' => 'Health profile saved successfully.']);
    }

    private function deleteProfile(): void
    {
        $data = $this->body();
        $memberId = (int) ($data['member_id'] ?? 0);

        if (!$memberId)
            $this->respond(['error' => 'member_id required'], 400);

        $this->model->deleteProfile($memberId);
        $this->respond(['success' => true, 'message' => 'Health profile deleted.']);
    }

    private function getTrips(): void
    {
        $userId = (int) ($_SESSION['user_id'] ?? 0);
        if (!$userId)
            $this->respond(['error' => 'Not logged in'], 401);

        $trips = $this->model->getTripsByUser($userId);
        $this->respond(['success' => true, 'trips' => $trips]);
    }

    private function toggleMeal(): void
    {
        $data = $this->body();
        $tripId = (int) ($data['trip_id'] ?? 0);
        $active = (bool) ($data['active'] ?? false);

        if (!$tripId)
            $this->respond(['error' => 'trip_id required'], 400);

        $this->model->setMealActive($tripId, $active);
        $this->respond(['success' => true, 'meal_active' => $active]);
    }

    private function respond(array $data, int $code = 200): void
    {
        http_response_code($code);
        echo json_encode($data);
        exit;
    }

    private function body(): array
    {
        return json_decode(file_get_contents('php://input'), true) ?? [];
    }
}

if (basename(__FILE__) === basename($_SERVER['SCRIPT_FILENAME'])) {
    (new HealthController())->handleRequest();
}