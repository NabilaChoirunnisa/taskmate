
<?php

class Task
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    // Mengambil semua data tugas
    public function getAll(): array
    {
        $sql = "SELECT * FROM tasks ORDER BY id DESC";
        $stmt = $this->db->query($sql);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Mengambil satu tugas berdasarkan ID
    public function getById(int $id): array|false
    {
        $sql = "SELECT * FROM tasks WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Menambahkan tugas
    public function create(array $data): bool
    {
        $sql = "INSERT INTO tasks
                (title, description, category, priority, deadline, status)
                VALUES
                (:title, :description, :category, :priority, :deadline, :status)";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'category' => $data['category'] ?? null,
            'priority' => $data['priority'] ?? 'Sedang',
            'deadline' => $data['deadline'] ?: null,
            'status' => $data['status'] ?? 'Belum Dikerjakan'
        ]);
    }

    // Memperbarui tugas
    public function update(int $id, array $data): bool
    {
        $sql = "UPDATE tasks SET
                title = :title,
                description = :description,
                category = :category,
                priority = :priority,
                deadline = :deadline,
                status = :status
                WHERE id = :id";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'id' => $id,
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'category' => $data['category'] ?? null,
            'priority' => $data['priority'] ?? 'Sedang',
            'deadline' => $data['deadline'] ?: null,
            'status' => $data['status'] ?? 'Belum Dikerjakan'
        ]);
    }

    // Menghapus tugas
    public function delete(int $id): bool
    {
        $sql = "DELETE FROM tasks WHERE id = :id";
        $stmt = $this->db->prepare($sql);

        return $stmt->execute(['id' => $id]);
    }
}
