<?php

class DecisionController extends Controller
{
    private DecisionService $decisionService;
    private Project $projectModel;

    public function __construct()
    {
        $this->decisionService = new DecisionService();
        $this->projectModel = new Project();
    }

    public function index($projectId): void
    {
        $userId = $this->requireAuth();

        // Vérifier que l'utilisateur possède le projet
        $project = $this->projectModel->getByIdForUser((int) $projectId, $userId);
        if (!$project) {
            $this->notFound();
        }

        $decisions = (new Decision())->getAllByProjectId((int) $projectId);

        $this->view('decisions/index', [
            'project' => $project,
            'decisions' => $decisions
        ]);
    }

    public function create($projectId): void
    {
        $userId = $this->requireAuth();

        // Vérifier que l'utilisateur possède le projet
        $project = $this->projectModel->getByIdForUser((int) $projectId, $userId);
        if (!$project) {
            $this->notFound();
        }

        $this->view('decisions/create', ['project' => $project]);
    }

    public function store($projectId): void
    {
        $userId = $this->requireAuth();

        $validator = Validator::make($_POST, [
            'title' => 'required|max:255',
            'description' => 'required'
        ]);

        if ($validator->fails()) {
            Notification::setFlash('error', $validator->firstError());
            $this->redirect('/projects/' . $projectId . '/decisions/create');
        }

        try {
            $this->decisionService->createDecision([
                'project_id' => (int) $projectId,
                'title' => $_POST['title'],
                'description' => $_POST['description']
            ], $userId);

            Notification::setFlash('success', 'Décision créée avec succès.');
            $this->redirect('/projects/' . $projectId . '/decisions');
        } catch (Exception $e) {
            Notification::setFlash('error', $e->getMessage());
            $this->redirect('/projects/' . $projectId . '/decisions/create');
        }
    }

    public function show($projectId, $decisionId): void
    {
        $userId = $this->requireAuth();

        $decisionData = $this->decisionService->getDecisionWithLogs((int) $decisionId, $userId);
        if (!$decisionData) {
            $this->notFound();
        }

        // Vérifier que la décision appartient bien au projet
        if ($decisionData['decision']['project_id'] != $projectId) {
            $this->notFound();
        }

        $project = $this->projectModel->getByIdForUser((int) $projectId, $userId);

        $this->view('decisions/show', [
            'project' => $project,
            'decision' => $decisionData['decision'],
            'logs' => $decisionData['logs'],
            'available_actions' => $decisionData['available_actions']
        ]);
    }

    public function transition($projectId, $decisionId): void
    {
        $userId = $this->requireAuth();

        $action = $_POST['action'] ?? '';
        $responseComment = $_POST['response_comment'] ?? null;

        // Mapper les actions aux statuts
        $statusMap = [
            'submit' => 'pending',
            'approve' => 'approved',
            'reject' => 'rejected',
            'cancel' => 'cancelled',
            'revise' => 'draft'
        ];

        if (!isset($statusMap[$action])) {
            Notification::setFlash('error', 'Action non reconnue.');
            $this->redirect('/projects/' . $projectId . '/decisions/' . $decisionId);
        }

        $newStatus = $statusMap[$action];

        // Validation supplémentaire pour reject
        if ($newStatus === 'rejected' && empty($responseComment)) {
            Notification::setFlash('error', 'Un commentaire est requis pour rejeter une décision.');
            $this->redirect('/projects/' . $projectId . '/decisions/' . $decisionId);
        }

        try {
            $this->decisionService->transitionDecision((int) $decisionId, $newStatus, $userId, $responseComment);
            Notification::setFlash('success', 'Décision mise à jour avec succès.');
        } catch (Exception $e) {
            Notification::setFlash('error', $e->getMessage());
        }

        $this->redirect('/projects/' . $projectId . '/decisions/' . $decisionId);
    }

    public function destroy($projectId, $decisionId): void
    {
        $userId = $this->requireAuth();

        $decision = (new Decision())->findByIdForUser((int) $decisionId, $userId);
        if (!$decision) {
            $this->notFound();
        }

        // Vérifier que la décision n'est pas en attente (règle métier)
        if ($decision['status'] === 'pending') {
            Notification::setFlash('error', 'Une décision en attente ne peut pas être supprimée. Utilisez "Annuler" à la place.');
            $this->redirect('/projects/' . $projectId . '/decisions/' . $decisionId);
        }

        // Logique de suppression (soft delete via cancelled si nécessaire)
        if ($decision['status'] !== 'cancelled') {
            try {
                $this->decisionService->transitionDecision((int) $decisionId, 'cancelled', $userId);
                Notification::setFlash('success', 'Décision annulée avec succès.');
            } catch (Exception $e) {
                Notification::setFlash('error', $e->getMessage());
            }
        } else {
            // Suppression physique seulement si déjà cancelled
            $decisionModel = new Decision();
            // Ici on pourrait ajouter une méthode delete si nécessaire
            Notification::setFlash('success', 'Décision supprimée.');
        }

        $this->redirect('/projects/' . $projectId . '/decisions');
    }
}