<?php

require_once __DIR__ . '/../Core/BaseModel.php';

class Task extends BaseModel
{
    private const STATUSES = [
        'Belum Dikerjakan',
        'Sedang Dikerjakan',
        'Selesai'
    ];

    private const PRIORITIES = [
        'Rendah',
        'Sedang',
        'Tinggi'
    ];

    public function getAll(array $filters = []): array
    {
        $where = [];
        $params = [];

        // Pencarian judul, deskripsi, dan kategori
        if (!empty($filters['q'])) {
            $where[] = '(title LIKE :q_title
                         OR description LIKE :q_description
                         OR category LIKE :q_category)';

            $keyword = '%' . trim($filters['q']) . '%';

            $params['q_title'] = $keyword;
            $params['q_description'] = $keyword;
            $params['q_category'] = $keyword;
        }

        // Filter status
        if (!empty($filters['status'])) {
            $where[] = 'status = :status';
            $params['status'] = $filters['status'];
        }

        // Filter prioritas
        if (!empty($filters['priority'])) {
            $where[] = 'priority = :priority';
            $params['priority'] = $filters['priority'];
        }

        // Filter kategori
        if (!empty($filters['category'])) {
            $where[] = 'category = :category';
            $params['category'] = $filters['category'];
        }

        $sql = 'SELECT id, title, description, category, priority,
                       deadline, status, created_at, updated_at
                FROM tasks';

        if ($where) {
            $sql .= ' WHERE ' . implode(' AND ', $where);
        }

        $sql .= " ORDER BY
            CASE WHEN deadline IS NULL THEN 1 ELSE 0 END,
            deadline ASC,
            FIELD(priority, 'Tinggi', 'Sedang', 'Rendah'),
            id DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    public function getById(int $id): array|false
    {
        $stmt = $this->db->prepare(
            'SELECT * FROM tasks WHERE id = :id'
        );

        $stmt->execute(['id' => $id]);

        return $stmt->fetch();
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO tasks
            (title, description, category, priority, deadline, status)
            VALUES
            (:title, :description, :category, :priority, :deadline, :status)'
        );

        $stmt->execute($this->normalize($data));

        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $values = $this->normalize($data);
        $values['id'] = $id;

        $stmt = $this->db->prepare(
            'UPDATE tasks SET
                title = :title,
                description = :description,
                category = :category,
                priority = :priority,
                deadline = :deadline,
                status = :status
             WHERE id = :id'
        );

        return $stmt->execute($values);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare(
            'DELETE FROM tasks WHERE id = :id'
        );

        return $stmt->execute(['id' => $id]);
    }

    private function normalize(array $data): array
    {
        $title = trim((string) ($data['title'] ?? ''));

        if ($title === '' || strlen($title) > 255) {
            throw new InvalidArgumentException(
                'Judul wajib diisi dan maksimal 255 karakter.'
            );
        }

        $priority = (string) ($data['priority'] ?? 'Sedang');
        $status = (string) ($data['status'] ?? 'Belum Dikerjakan');

        if (!in_array($priority, self::PRIORITIES, true)) {
            throw new InvalidArgumentException('Prioritas tidak valid.');
        }

        if (!in_array($status, self::STATUSES, true)) {
            throw new InvalidArgumentException('Status tugas tidak valid.');
        }

        $deadline = trim((string) ($data['deadline'] ?? ''));

        if ($deadline !== '') {
            $date = DateTime::createFromFormat('Y-m-d', $deadline);

            if (!$date || $date->format('Y-m-d') !== $deadline) {
                throw new InvalidArgumentException(
                    'Format deadline harus YYYY-MM-DD.'
                );
            }
        }

        return [
            'title' => $title,
            'description' => trim((string) ($data['description'] ?? '')) ?: null,
            'category' => trim((string) ($data['category'] ?? '')) ?: null,
            'priority' => $priority,
            'deadline' => $deadline ?: null,
            'status' => $status,
        ];
    }
}
