<?php

session_start();

header('Content-Type: application/json');

if (empty($_SESSION['user_id'])) {

    http_response_code(401);

    echo json_encode([
        'error' => 'Unauthorized'
    ]);

    exit;
}

require_once __DIR__ . '/../models/TrackerModel.php';

class TrackerController
{
    private $model;

    public function __construct()
    {
        $this->model = new TrackerModel();
    }

    // ── JSON Response ────────────────────────────────────────
    private function respond($data, $code = 200)
    {
        http_response_code($code);

        echo json_encode($data);

        exit;
    }

    // ── Read Request Body ────────────────────────────────────
    private function body()
    {
        return json_decode(
            file_get_contents('php://input'),
            true
        ) ?? [];
    }

    // ── Main Router ──────────────────────────────────────────
    public function handleRequest()
    {
        $action = $_GET['action'] ?? '';

        $method = $_SERVER['REQUEST_METHOD'];

        // ── Get Trips ────────────────────────────────────────
        if (
            $action === 'get_trips'
            && $method === 'GET'
        ) {

            $trips = $this->model->getTrips();

            $this->respond([
                'success' => true,
                'trips' => $trips
            ]);
        }

        // ── Get Tasks ────────────────────────────────────────
        if (
            $action === 'get_items'
            && $method === 'GET'
        ) {

            $tripId = (int) ($_GET['trip_id'] ?? 0);

            if (!$tripId) {

                $this->respond([
                    'error' => 'trip_id required'
                ], 400);
            }

            $items = $this->model->getItems($tripId);

            $this->respond([
                'success' => true,
                'items' => $items
            ]);
        }

        // ── Add Task ─────────────────────────────────────────
        if (
            $action === 'add_item'
            && $method === 'POST'
        ) {

            $data = $this->body();

            $tripId = (int) ($data['trip_id'] ?? 0);

            $title = trim($data['title'] ?? '');

            if (!$tripId || !$title) {

                $this->respond([
                    'error' => 'trip_id and title required'
                ], 400);
            }

            $this->model->addItem(
                $tripId,
                $title
            );

            $this->respond([
                'success' => true,
                'message' => 'Task added.'
            ]);
        }

        // ── Delete Task ──────────────────────────────────────
        if (
            $action === 'delete_item'
            && $method === 'DELETE'
        ) {

            $data = $this->body();

            $id = (int) ($data['id'] ?? 0);

            if (!$id) {

                $this->respond([
                    'error' => 'id required'
                ], 400);
            }

            $this->model->deleteItem($id);

            $this->respond([
                'success' => true,
                'message' => 'Task deleted.'
            ]);
        }

        // ── Invalid Route ────────────────────────────────────
        $this->respond([
            'error' => 'Unknown action or method'
        ], 404);
    }
}

$controller = new TrackerController();

$controller->handleRequest();