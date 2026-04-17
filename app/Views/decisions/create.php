<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="container mx-auto px-4 py-8">
    <div class="max-w-2xl mx-auto">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Nouvelle décision</h1>
                <p class="text-gray-600 mt-1">Projet : <?php echo htmlspecialchars($project['title']); ?></p>
            </div>
            <a href="<?php echo BASE_URL; ?>/projects/<?php echo $project['id']; ?>/decisions" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg">
                Retour à la liste
            </a>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <form action="<?php echo BASE_URL; ?>/projects/<?php echo $project['id']; ?>/decisions/store" method="POST">
                <div class="mb-4">
                    <label for="title" class="block text-sm font-medium text-gray-700 mb-2">
                        Titre de la décision *
                    </label>
                    <input type="text" id="title" name="title" required
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                           placeholder="Entrez le titre de votre décision">
                </div>

                <div class="mb-6">
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                        Description détaillée *
                    </label>
                    <textarea id="description" name="description" rows="6" required
                              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                              placeholder="Décrivez en détail la décision à prendre..."></textarea>
                    <p class="text-sm text-gray-500 mt-1">
                        Soyez précis sur les enjeux, les options envisagées et les critères de décision.
                    </p>
                </div>

                <div class="bg-blue-50 border border-blue-200 rounded-md p-4 mb-6">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-blue-400" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <div class="ml-3">
                            <h3 class="text-sm font-medium text-blue-800">À propos du processus de décision</h3>
                            <div class="mt-2 text-sm text-blue-700">
                                <ul class="list-disc list-inside space-y-1">
                                    <li>La décision sera créée en <strong>brouillon</strong> et pourra être modifiée</li>
                                    <li>Une fois soumise, elle passera en <strong>attente de validation</strong></li>
                                    <li>Les décisions approuvées ne peuvent plus être modifiées</li>
                                    <li>Toutes les actions sont tracées dans l'historique</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex justify-end space-x-3">
                    <a href="<?php echo BASE_URL; ?>/projects/<?php echo $project['id']; ?>/decisions" class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-6 py-2 rounded-lg">
                        Annuler
                    </a>
                    <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-2 rounded-lg">
                        Créer la décision
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>