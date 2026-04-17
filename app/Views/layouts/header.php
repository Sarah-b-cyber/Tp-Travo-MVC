<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Travo</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="min-h-screen bg-slate-100 text-slate-800">
    <header class="bg-blue-900 text-white shadow-md">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-6 py-4">
            <a href="<?php echo BASE_URL; ?>/" class="text-2xl font-bold tracking-tight">Travo</a>

            <nav class="flex items-center gap-6 text-sm font-medium">
                <a href="<?php echo BASE_URL; ?>/" class="transition hover:text-blue-200">Accueil</a>
                <a href="<?php echo BASE_URL; ?>/projects" class="transition hover:text-blue-200">Chantiers</a>
                <a href="<?php echo BASE_URL; ?>/about" class="transition hover:text-blue-200">À propos</a>
                <?php if (Auth::check()) : ?>
                    <a href="<?php echo BASE_URL; ?>/account" class="transition hover:text-blue-200">Mon compte</a>
                    <span class="text-blue-200">Bonjour <?php echo htmlspecialchars(Auth::user()['name'], ENT_QUOTES, 'UTF-8'); ?> !</span>
                    <form action="<?php echo BASE_URL; ?>/logout" method="POST" class="inline">
                        <button type="submit" class="rounded-lg bg-red-600 px-3 py-1 text-xs font-semibold text-white transition hover:bg-red-700">Déconnexion</button>
                    </form>
                <?php else: ?>
                    <a href="<?php echo BASE_URL; ?>/login" class="transition hover:text-blue-200">Connexion</a>
                    <a href="<?php echo BASE_URL; ?>/register" class="rounded-lg bg-blue-600 px-3 py-1 text-xs font-semibold text-white transition hover:bg-blue-700">Inscription</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>

    <main class="mx-auto max-w-6xl px-6 py-10">
        <?php $flash = Notification::getFlash(); ?>

        <?php if ($flash): ?>
            <?php
                $flashClasses = $flash['type'] === 'success'
                    ? 'bg-emerald-50 text-emerald-900 ring-emerald-200'
                    : 'bg-red-50 text-red-900 ring-red-200';
            ?>
            <div class="mb-6 rounded-2xl p-4 text-sm ring-1 <?php echo $flashClasses; ?>">
                <?php echo htmlspecialchars($flash['message'], ENT_QUOTES, 'UTF-8'); ?>
            </div>
        <?php endif; ?>