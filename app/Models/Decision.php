<?php

class Decision
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getConnection();
    }

    public function create(array $data): int
    {
        $sql = "INSERT INTO decisions (project_id, user_id, title, description, status)
                VALUES (:project_id, :user_id, :title, :description, :status)";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            'project_id' => $data['project_id'],
            'user_id' => $data['user_id'],
            'title' => $data['title'],
            'description' => $data['description'],
            'status' => $data['status'] ?? 'draft'
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    public function findById(int $id): ?array
    {
        $sql = "SELECT * FROM decisions WHERE id = :id LIMIT 1";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $id]);

        $decision = $stmt->fetch();
        return $decision ?: null;
    }

    public function findByIdForUser(int $id, int $userId): ?array
    {
        $sql = "SELECT d.* FROM decisions d
                INNER JOIN projects p ON d.project_id = p.id
                WHERE d.id = :id AND p.user_id = :user_id
                LIMIT 1";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            'id' => $id,
            'user_id' => $userId
        ]);

        $decision = $stmt->fetch();
        return $decision ?: null;
    }

    public function getAllByProjectId(int $projectId): array
    {
        $sql = "SELECT d.*, u.name as author_name
                FROM decisions d
                LEFT JOIN users u ON d.user_id = u.id
                WHERE d.project_id = :project_id
                ORDER BY d.created_at DESC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['project_id' => $projectId]);

        return $stmt->fetchAll();
    }

    public function updateStatus(int $id, string $status, ?string $responseComment = null): bool
    {
        $sql = "UPDATE decisions
                SET status = :status,
                    response_comment = :response_comment,
                    validated_at = " . ($status === 'approved' || $status === 'rejected' ? 'NOW()' : 'NULL') . ",
                    updated_at = NOW()
                WHERE id = :id";

        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            'id' => $id,
            'status' => $status,
            'response_comment' => $responseComment
        ]);
    }

    public function canTransition(string $fromStatus, string $toStatus): bool
    {
        $allowedTransitions = [
            'draft' => ['pending', 'cancelled'],
            'pending' => ['approved', 'rejected', 'cancelled'],
            'rejected' => ['draft'],
            'approved' => [], // définitif
            'cancelled' => [] // définitif
        ];

        return isset($allowedTransitions[$fromStatus]) &&
               in_array($toStatus, $allowedTransitions[$fromStatus]);
    }

    public function getAvailableActions(string $status): array
    {
        $actions = [
            'draft' => ['submit', 'cancel'],
            'pending' => ['approve', 'reject', 'cancel'],
            'rejected' => ['revise'],
            'approved' => [], // aucune action possible
            'cancelled' => [] // aucune action possible
        ];

        return $actions[$status] ?? [];
    }

    public function isEditable(string $status): bool
    {
        // Seules les décisions en brouillon peuvent être modifiées
        return $status === 'draft';
    }

    public function isDeletable(string $status): bool
    {
        // Les décisions en attente ne peuvent pas être supprimées physiquement
        return $status !== 'pending';
    }
}