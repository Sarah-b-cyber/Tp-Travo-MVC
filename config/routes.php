<?php

//Routes pour la page d'accueil et autre pages statiques
$router->get('/', [$homeController, 'index']);
$router->get('/about', [$homeController, 'about']);

// Routes pour la connexion et l'inscription
$router->get('/register', [$authController, 'showRegister']);
$router->post('/register', [$authController, 'register']);
$router->get('/login', [$authController, 'showLogin']);
$router->post('/login', [$authController, 'login']);
$router->post('/logout', [$authController, 'logout']);
$router->get('/account', [$authController, 'account']);

// Routes pour les projets
$router->get('/projects', [$projectController, 'index']);
$router->get('/projects/create', [$projectController, 'create']); //Afficher le formulaire de création
$router->post('/projects/store', [$projectController, 'store']); //Ajouter le projet en BDD
$router->get('/projects/{id}/edit', [$projectController, 'edit']);
$router->post('/projects/{id}/update', [$projectController, 'update']);
$router->post('/projects/{id}/delete', [$projectController, 'destroy']);
$router->get('/projects/{id}', [$projectController, 'show']);

// Routes pour les updates
$router->get('/projects/{id}/updates', [$updateController, 'index']);
$router->get('/projects/{id}/updates/create', [$updateController, 'create']);
$router->post('/projects/{id}/updates/store', [$updateController, 'store']);

// Routes pour les médias
$router->post('/media/store', [$mediaController, 'store']);
$router->post('/media/{id}/delete', [$mediaController, 'destroy']);

// Routes pour les décisions
$router->get('/projects/{id}/decisions', [$decisionController, 'index']);
$router->get('/projects/{id}/decisions/create', [$decisionController, 'create']);
$router->post('/projects/{id}/decisions/store', [$decisionController, 'store']);
$router->get('/projects/{id}/decisions/{decisionId}', [$decisionController, 'show']);
$router->post('/projects/{id}/decisions/{decisionId}/transition', [$decisionController, 'transition']);
$router->post('/projects/{id}/decisions/{decisionId}/delete', [$decisionController, 'destroy']);

