<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        <!-- En-tête -->
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-3xl font-bold text-gray-900"><?php echo htmlspecialchars($decision['title']); ?></h1>
                <p class="text-gray-600 mt-1">Projet : <?php echo htmlspecialchars($project['title']); ?></p>
            </div>
            <div class="flex space-x-3">
                <a href="<?php echo BASE_URL; ?>/projects/<?php echo $project['id']; ?>/decisions" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg">
                    Retour à la liste
                </a>
                <?php if (in_array('delete', $available_actions)): ?>
                    <form action="<?php echo BASE_URL; ?>/projects/<?php echo $project['id']; ?>/decisions/<?php echo $decision['id']; ?>/delete" method="POST" class="inline"
                          onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette décision ?')">
                        <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg">
                            Supprimer
                        </button>
                    </form>
                <?php endif; ?>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Détails de la décision -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-lg shadow-md p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-xl font-semibold text-gray-900">Détails de la décision</h2>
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
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium <?php echo $statusColors[$decision['status']]; ?>">
                            <?php echo $statusLabels[$decision['status']]; ?>
                        </span>
                    </div>

                    <div class="prose max-w-none">
                        <p class="text-gray-700 leading-relaxed"><?php echo nl2br(htmlspecialchars($decision['description'])); ?></p>
                    </div>

                    <?php if ($decision['response_comment']): ?>
                        <div class="mt-6 p-4 bg-gray-50 rounded-lg">
                            <h3 class="text-sm font-medium text-gray-900 mb-2">Commentaire de réponse</h3>
                            <p class="text-gray-700"><?php echo nl2br(htmlspecialchars($decision['response_comment'])); ?></p>
                        </div>
                    <?php endif; ?>

                    <div class="mt-6 pt-4 border-t border-gray-200">
                        <div class="flex items-center justify-between text-sm text-gray-500">
                            <span>Créée le <?php echo date('d/m/Y à H:i', strtotime($decision['created_at'])); ?></span>
                            <?php if ($decision['validated_at']): ?>
                                <span>Validée le <?php echo date('d/m/Y à H:i', strtotime($decision['validated_at'])); ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Actions disponibles -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Actions disponibles</h3>

                    <?php if (!empty($available_actions)): ?>
                        <form action="<?php echo BASE_URL; ?>/projects/<?php echo $project['id']; ?>/decisions/<?php echo $decision['id']; ?>/transition" method="POST" class="space-y-3">
                            <?php if (in_array('submit', $available_actions)): ?>
                                <button type="submit" name="action" value="submit" class="w-full bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg">
                                    Soumettre pour validation
                                </button>
                            <?php endif; ?>

                            <?php if (in_array('approve', $available_actions)): ?>
                                <button type="submit" name="action" value="approve" class="w-full bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg">
                                    Approuver
                                </button>
                            <?php endif; ?>

                            <?php if (in_array('reject', $available_actions)): ?>
                                <div>
                                    <button type="button" onclick="showRejectForm()" class="w-full bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg">
                                        Rejeter
                                    </button>
                                    <div id="reject-form" class="hidden mt-3">
                                        <textarea name="response_comment" rows="3" placeholder="Commentaire obligatoire pour le rejet..."
                                                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent"></textarea>
                                        <button type="submit" name="action" value="reject" class="w-full mt-2 bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg">
                                            Confirmer le rejet
                                        </button>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <?php if (in_array('cancel', $available_actions)): ?>
                                <button type="submit" name="action" value="cancel" class="w-full bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg">
                                    Annuler
                                </button>
                            <?php endif; ?>

                            <?php if (in_array('revise', $available_actions)): ?>
                                <button type="submit" name="action" value="revise" class="w-full bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-lg">
                                    Remettre en brouillon
                                </button>
                            <?php endif; ?>
                        </form>
                    <?php else: ?>
                        <p class="text-gray-500 text-sm">Aucune action disponible pour cette décision.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Historique -->
        <div class="mt-8">
            <div class="bg-white rounded-lg shadow-md">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-xl font-semibold text-gray-900">Historique des actions</h2>
                </div>
                <div class="divide-y divide-gray-200">
                    <?php if (empty($logs)): ?>
                        <div class="p-6 text-center text-gray-500">
                            Aucun historique disponible
                        </div>
                    <?php else: ?>
                        <?php foreach ($logs as $log): ?>
                            <div class="p-6">
                                <div class="flex items-start">
                                    <div class="flex-shrink-0">
                                        <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                                            <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                            </svg>
                                        </div>
                                    </div>
                                    <div class="ml-4 flex-1">
                                        <p class="text-sm font-medium text-gray-900"><?php echo htmlspecialchars($log['message']); ?></p>
                                        <p class="text-sm text-gray-500">
                                            Le <?php echo date('d/m/Y à H:i', strtotime($log['created_at'])); ?>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function showRejectForm() {
    document.getElementById('reject-form').classList.remove('hidden');
}
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>