<?php
declare(strict_types=1);

require_once __DIR__ . '/../Models/Task.php';

/**
 * Lapisan controller untuk operasi tugas.
 * Endpoint API menggunakan model yang sama agar aturan bisnis tetap konsisten.
 */
class TaskController
{
    public function __construct(private Task $tasks) {}

    public function index(array $filters = []): array
    {
        return $this->tasks->getAll($filters);
    }

    public function show(int $id): array|false
    {
        return $this->tasks->getById($id);
    }
}
