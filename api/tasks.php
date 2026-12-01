<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Models/Task.php';
require_once __DIR__ . '/../app/Controllers/TaskController.php';

function jsonResponse(int $status, array $payload): never
{
    http_response_code($status);
    echo json_encode(
        $payload,
        JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE
    );
    exit;
}

try {
    $taskModel = new Task($pdo);
    $taskController = new TaskController($taskModel);

    $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
    $id = isset($_GET['id'])
        ? filter_var($_GET['id'], FILTER_VALIDATE_INT)
        : null;

    if (isset($_GET['id']) && (!$id || $id < 1)) {
        jsonResponse(400, ['message' => 'ID tugas tidak valid.']);
    }

    switch ($method) {

        case 'GET':

            if ($id) {
                $task = $taskController->show($id);

                if (!$task) {
                    jsonResponse(404, [
                        'message' => 'Tugas tidak ditemukan.'
                    ]);
                }

                jsonResponse(200, $task);
            }

            $filters = [
                'q' => trim((string) ($_GET['q'] ?? '')),
                'status' => trim((string) ($_GET['status'] ?? '')),
                'priority' => trim((string) ($_GET['priority'] ?? '')),
                'category' => trim((string) ($_GET['category'] ?? '')),
            ];

            jsonResponse(200, $taskController->index($filters));

        case 'POST':

            $data = json_decode(
                file_get_contents('php://input'),
                true
            );

            if (!is_array($data)) {
                jsonResponse(400, [
                    'message' => 'Body harus berupa JSON yang valid.'
                ]);
            }

            $newId = $taskController->create($data);

            jsonResponse(201, [
                'message' => 'Tugas berhasil ditambahkan.',
                'id' => $newId
            ]);

        case 'PUT':

            if (!$id) {
                jsonResponse(400, [
                    'message' => 'ID tugas wajib disertakan.'
                ]);
            }

            $data = json_decode(
                file_get_contents('php://input'),
                true
            );

            if (!is_array($data)) {
                jsonResponse(400, [
                    'message' => 'Body harus berupa JSON yang valid.'
                ]);
            }

            if (!$taskController->update($id, $data)) {
                jsonResponse(404, [
                    'message' => 'Tugas tidak ditemukan.'
                ]);
            }

            jsonResponse(200, [
                'message' => 'Tugas berhasil diperbarui.'
            ]);

        case 'DELETE':

            if (!$id) {
                jsonResponse(400, [
                    'message' => 'ID tugas wajib disertakan.'
                ]);
            }

            if (!$taskController->delete($id)) {
                jsonResponse(404, [
                    'message' => 'Tugas tidak ditemukan.'
                ]);
            }

            jsonResponse(200, [
                'message' => 'Tugas berhasil dihapus.'
            ]);

        default:

            header('Allow: GET, POST, PUT, DELETE');

            jsonResponse(405, [
                'message' => 'Metode HTTP tidak diizinkan.'
            ]);
    }

} catch (InvalidArgumentException $e) {

    jsonResponse(422, [
        'message' => $e->getMessage()
    ]);

} catch (Throwable $e) {

    error_log('TaskMate API error: ' . $e->getMessage());

    jsonResponse(500, [
        'message' => 'Terjadi kesalahan pada server. Periksa log aplikasi.'
    ]);
}
