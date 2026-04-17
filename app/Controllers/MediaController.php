<?php

class MediaController extends Controller
{
    private Project $projectModel;
    private Media $mediaModel;

    public function __construct()
    {
        $this->projectModel = new Project();
        $this->mediaModel = new Media();
    }

    public function store(): void
    {
        $userId = $this->requireAuth();

        $entityType = $_POST['entity_type'] ?? '';
        $entityId = (int) ($_POST['entity_id'] ?? 0);
        $category = $_POST['category'] ?? '';

        if ($entityType !== 'project') {
            Notification::setFlash('error', 'Vous pouvez uploader des fichiers uniquement pour les projets.');
            $this->redirect('/projects');
        }

        $project = $this->projectModel->getByIdForUser($entityId, $userId);

        if (!$project) {
            $this->notFound();
        }

        if (!isset($_FILES['file'])) {
            Notification::setFlash('error', 'Aucun fichier envoyé.');
            $this->redirect('/projects/' . $entityId);
        }

        $file = $_FILES['file'];

        // Vérifier les erreurs d'upload
        if ($file['error'] !== UPLOAD_ERR_OK) {
            Notification::setFlash('error', 'Erreur lors de l\'upload du fichier.');
            $this->redirect('/projects/' . $entityId);
        }

        // Vérifier la taille (max 10MB)
        if ($file['size'] > 10 * 1024 * 1024) {
            Notification::setFlash('error', 'Le fichier est trop volumineux (maximum 10MB).');
            $this->redirect('/projects/' . $entityId);
        }

        // Vérifier le type de fichier
        $allowedTypes = [
            'photo' => ['image/jpeg', 'image/png', 'image/gif', 'image/webp'],
            'document' => ['application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'text/plain']
        ];

        if (!isset($allowedTypes[$category]) || !in_array($file['type'], $allowedTypes[$category])) {
            Notification::setFlash('error', 'Type de fichier non autorisé.');
            $this->redirect('/projects/' . $entityId);
        }

        // Générer un nom unique pour le fichier
        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $storedName = uniqid() . '_' . time() . '.' . $extension;

        // Créer le dossier uploads s'il n'existe pas
        $uploadDir = __DIR__ . '/../../storage/uploads/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $destination = $uploadDir . $storedName;

        if (!move_uploaded_file($file['tmp_name'], $destination)) {
            Notification::setFlash('error', 'Erreur lors de la sauvegarde du fichier.');
            $this->redirect('/projects/' . $entityId);
        }

        // Enregistrer en base de données
        $this->mediaModel->create([
            'entity_type' => $entityType,
            'entity_id' => $entityId,
            'category' => $category,
            'original_name' => $file['name'],
            'stored_name' => $storedName,
            'extension' => $extension,
            'file_size' => $file['size'],
            'uploaded_by' => $userId,
        ]);

        Notification::setFlash('success', 'Fichier ajouté avec succès.');
        $this->redirect('/projects/' . $entityId);
    }

    public function destroy($id): void
    {
        $userId = $this->requireAuth();

        $media = $this->mediaModel->findById((int) $id);

        if (!$media) {
            $this->notFound();
        }

        if ($media['entity_type'] !== 'project') {
            $this->notFound();
        }

        $project = $this->projectModel->getByIdForUser((int) $media['entity_id'], $userId);

        if (!$project) {
            $this->notFound();
        }

        $filePath = __DIR__ . '/../../storage/uploads/' . $media['stored_name'];

        if (file_exists($filePath)) {
            unlink($filePath);
        }

        $this->mediaModel->delete((int) $id);

        Notification::setFlash('success', 'Fichier supprimé avec succès.');
        $this->redirect('/projects/' . $media['entity_id']);
    }
}