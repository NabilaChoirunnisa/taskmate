
<?php

header("Content-Type: application/json; charset=UTF-8");

require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../app/Models/Task.php";

function response(int $status, array $data): void
{
    http_response_code($status);
    echo json_encode($data);
    exit;
}

try {
    $task = new Task($pdo);

    $method = $_SERVER['REQUEST_METHOD'];
    $id = isset($_GET['id']) ? (int) $_GET['id'] : null;

    switch ($method) {

        // Menampilkan seluruh tugas atau satu tugas
        case 'GET':
            if ($id) {
                $result = $task->getById($id);

                if (!$result) {
                    response(404, [
                        'message' => 'Tugas tidak ditemukan'
                    ]);
                }

                response(200, $result);
            }

            response(200, $task->getAll());
            break;

        // Menambahkan tugas baru
        case 'POST':
            $data = json_decode(file_get_contents("php://input"), true);

            if (!is_array($data) || empty($data['title'])) {
                response(400, [
                    'message' => 'Judul tugas wajib diisi'
                ]);
            }

            $task->create($data);

            response(201, [
                'message' => 'Tugas berhasil ditambahkan'
            ]);
            break;

        // Mengubah tugas
        case 'PUT':
            if (!$id) {
                response(400, [
                    'message' => 'ID tugas wajib disertakan'
                ]);
            }

            if (!$task->getById($id)) {
                response(404, [
                    'message' => 'Tugas tidak ditemukan'
                ]);
            }

            $data = json_decode(file_get_contents("php://input"), true);

            if (!is_array($data) || empty($data['title'])) {
                response(400, [
                    'message' => 'Judul tugas wajib diisi'
                ]);
            }

            $task->update($id, $data);

            response(200, [
                'message' => 'Tugas berhasil diperbarui'
            ]);
            break;

        // Menghapus tugas
        case 'DELETE':
            if (!$id) {
                response(400, [
                    'message' => 'ID tugas wajib disertakan'
                ]);
            }

            if (!$task->getById($id)) {
                response(404, [
                    'message' => 'Tugas tidak ditemukan'
                ]);
            }

            $task->delete($id);

            response(200, [
                'message' => 'Tugas berhasil dihapus'
            ]);
            break;

        default:
            response(405, [
                'message' => 'Metode HTTP tidak diizinkan'
            ]);
    }

} catch (Throwable $e) {
    response(500, [
        'message' => 'Terjadi kesalahan pada server',
        'error' => $e->getMessage()
    ]);
}
