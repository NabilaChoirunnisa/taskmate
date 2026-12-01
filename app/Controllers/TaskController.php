<?php
declare(strict_types=1);

require_once __DIR__ . '/../Models/Task.php';

class TaskController
{
    public function __construct(private Task $tasks) {}

    // Menampilkan seluruh tugas
    public function index(array $filters = []): array
    {
        return $this->tasks->getAll($filters);
    }

    // Menampilkan tugas berdasarkan ID
    public function show(int $id): array|false
    {
        return $this->tasks->getById($id);
    }

    // Menambahkan tugas
    public function create(array $data): int
    {
        return $this->tasks->create($data);
    }

    // Memperbarui tugas
    public function update(int $id, array $data): bool
    {
        if (!$this->tasks->getById($id)) {
            return false;
        }

        return $this->tasks->update($id, $data);
    }

    // Menghapus tugas
    public function delete(int $id): bool
    {
        if (!$this->tasks->getById($id)) {
            return false;
        }

        return $this->tasks->delete($id);
    }
}
