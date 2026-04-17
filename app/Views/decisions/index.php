<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Décisions du projet</h1>
            <p class="text-gray-600 mt-1"><?php echo htmlspecialchars($project['title']); ?></p>
        </div>
        <div class="flex space-x-3">
            <a href="<?php echo BASE_URL; ?>/projects/<?php echo $project['id']; ?>" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg">
                Retour au projet
            </a>
            <a href="<?php echo BASE_URL; ?>/projects/<?php echo $project['id']; ?>/decisions/create" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg">
                Nouvelle décision
            </a>
        </div>
    </div>

    <?php if (empty($decisions)): ?>
        <div class="bg-white rounded-lg shadow-md p-8 text-center">
            <div class="text-gray-400 mb-4">
                <svg class="mx-auto h-12 w-12" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
            </div>
            <h3 class="text-lg font-medium text-gray-900 mb-2">Aucune décision</h3>
            <p class="text-gray-500 mb-4">Commencez par créer votre première décision pour ce projet.</p>
            <a href="<?php echo BASE_URL; ?>/projects/<?php echo $project['id']; ?>/decisions/create" class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-2 rounded-lg">
                Créer une décision
            </a>
        </div>
    <?php else: ?>
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-lg font-semibold text-gray-900">Liste des décisions</h2>
            </div>
            <div class="divide-y divide-gray-200">
                <?php foreach ($decisions as $decision): ?>
                    <div class="p-6 hover:bg-gray-50">
                        <div class="flex items-center justify-between">
                            <div class="flex-1">
                                <h3 class="text-lg font-medium text-gray-900">
                                    <a href="<?php echo BASE_URL; ?>/projects/<?php echo $project['id']; ?>/decisions/<?php echo $decision['id']; ?>" class="hover:text-blue-600">
                                        <?php echo htmlspecialchars($decision['title']); ?>
                                    </a>
                                </h3>
                                <p class="text-gray-600 mt-1 line-clamp-2">
                                    <?php echo htmlspecialchars(substr($decision['description'], 0, 150)); ?>
                                    <?php if (strlen($decision['description']) > 150): ?>...<?php endif; ?>
                                </p>
                                <div class="flex items-center mt-2 text-sm text-gray-500">
                                    <span>Créée le <?php echo date('d/m/Y à H:i', strtotime($decision['created_at'])); ?></span>
                                    <?php if ($decision['validated_at']): ?>
                                        <span class="mx-2">•</span>
                                        <span>Validée le <?php echo date('d/m/Y à H:i', strtotime($decision['validated_at'])); ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="ml-4 flex items-center space-x-3">
                                <?php
                                $statusColors = [
                                    'draft' => 'bg-gray-100 text-gray-800',
                                    'pending' => 'bg-yellow-100 text-yellow-800',
                                    'approved' => 'bg-green-100 text-green-800',
                                    'rejected' => 'bg-red-100 text-red-800',
                                    'cancelled' => 'bg-gray-100 text-gray-800'
                                ];
                                $statusLabels = [
                                    'draft' => 'Brouillon',
                                    'pending' => 'En attente',
                                    'approved' => 'Approuvée',
                                    'rejected' => 'Rejetée',
                                    'cancelled' => 'Annulée'
                                ];
                                ?>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium <?php echo $statusColors[$decision['status']]; ?>">
                                    <?php echo $statusLabels[$decision['status']]; ?>
                                </span>
                                <a href="<?php echo BASE_URL; ?>/projects/<?php echo $project['id']; ?>/decisions/<?php echo $decision['id']; ?>" class="text-blue-600 hover:text-blue-800">
                                    Voir détails →
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>