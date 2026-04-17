<?php

class DecisionService
{
    private Decision $decisionModel;
    private DecisionLog $decisionLogModel;
    private Project $projectModel;

    public function __construct()
    {
        $this->decisionModel = new Decision();
        $this->decisionLogModel = new DecisionLog();
        $this->projectModel = new Project();
    }

    public function createDecision(array $data, int $userId): int
    {
        // Vérifier que l'utilisateur possède le projet
        $project = $this->projectModel->getByIdForUser($data['project_id'], $userId);
        if (!$project) {
            throw new Exception("Vous n'avez pas accès à ce projet.");
        }

        $decisionData = [
            'project_id' => $data['project_id'],
            'user_id' => $userId,
            'title' => $data['title'],
            'description' => $data['description'],
            'status' => 'draft'
        ];

        $decisionId = $this->decisionModel->create($decisionData);

        // Log de création
        $this->decisionLogModel->create([
            'decision_id' => $decisionId,
            'user_id' => $userId,
            'from_status' => '',
            'to_status' => 'draft',
            'message' => 'Décision créée en brouillon'
        ]);

        return $decisionId;
    }

    public function transitionDecision(int $decisionId, string $newStatus, int $userId, ?string $responseComment = null): void
    {
        // Récupérer la décision
        $decision = $this->decisionModel->findByIdForUser($decisionId, $userId);
        if (!$decision) {
            throw new Exception("Décision introuvable ou accès non autorisé.");
        }

        $currentStatus = $decision['status'];

        // Vérifier que la transition est autorisée
        if (!$this->decisionModel->canTransition($currentStatus, $newStatus)) {
            throw new Exception("Transition d'état non autorisée.");
        }

        // Générer le message de log selon la transition
        $message = $this->generateTransitionMessage($currentStatus, $newStatus, $userId);

        // Effectuer la transition
        $this->decisionModel->updateStatus($decisionId, $newStatus, $responseComment);

        // Créer le log
        $this->decisionLogModel->create([
            'decision_id' => $decisionId,
            'user_id' => $userId,
            'from_status' => $currentStatus,
            'to_status' => $newStatus,
            'message' => $message
        ]);
    }

    private function generateTransitionMessage(string $fromStatus, string $toStatus, int $userId): string
    {
        $user = (new User())->findById($userId);
        $userName = $user ? $user['name'] : 'Utilisateur';

        $messages = [
            'draft_pending' => 'Décision envoyée en validation',
            'draft_cancelled' => 'Décision annulée par l\'auteur',
            'pending_approved' => 'Décision approuvée par ' . $userName,
            'pending_rejected' => 'Décision rejetée par ' . $userName,
            'pending_cancelled' => 'Décision annulée',
            'rejected_draft' => 'Décision remise en brouillon pour retravail'
        ];

        $key = $fromStatus . '_' . $toStatus;
        return $messages[$key] ?? 'Transition d\'état: ' . $fromStatus . ' → ' . $toStatus;
    }

    public function canUserAccessDecision(int $decisionId, int $userId): bool
    {
        $decision = $this->decisionModel->findByIdForUser($decisionId, $userId);
        return $decision !== null;
    }

    public function getDecisionWithLogs(int $decisionId, int $userId): ?array
    {
        $decision = $this->decisionModel->findByIdForUser($decisionId, $userId);
        if (!$decision) {
            return null;
        }

        $logs = $this->decisionLogModel->getByDecisionId($decisionId);

        return [
            'decision' => $decision,
            'logs' => $logs,
            'available_actions' => $this->decisionModel->getAvailableActions($decision['status'])
        ];
    }
}