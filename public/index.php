<?php
session_start();

//1. On charge la classe Router.
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../app/Core/Router.php';
require_once __DIR__ . '/../app/Core/Controller.php';
require_once __DIR__ . '/../app/Core/Database.php';
require_once __DIR__ . '/../app/Core/Auth.php';
require_once __DIR__ . '/../app/Core/Validator.php';
require_once __DIR__ . '/../app/Core/Notification.php';

require_once __DIR__ . '/../app/Models/Project.php';
require_once __DIR__ . '/../app/Models/User.php';
require_once __DIR__ . '/../app/Models/Media.php';
require_once __DIR__ . '/../app/Models/ProjectUpdate.php';
require_once __DIR__ . '/../app/Models/Decision.php';
require_once __DIR__ . '/../app/Models/DecisionLog.php';

require_once __DIR__ . '/../app/Services/DecisionService.php';

require_once __DIR__ . '/../app/Controllers/HomeController.php';
require_once __DIR__ . '/../app/Controllers/ProjectController.php';
require_once __DIR__ . '/../app/Controllers/AuthController.php';
require_once __DIR__ . '/../app/Controllers/MediaController.php';
require_once __DIR__ . '/../app/Controllers/UpdateController.php';
require_once __DIR__ . '/../app/Controllers/ErrorController.php';
require_once __DIR__ . '/../app/Controllers/DecisionController.php';

//2. On crée un objet routeur.
$router = new Router();
$homeController = new HomeController();
$projectController = new ProjectController();
$authController = new AuthController();
$mediaController = new MediaController();
$updateController = new UpdateController();
$decisionController = new DecisionController();


//3. On charge le fichier de routes.
require_once __DIR__ . '/../config/routes.php';

//4. On demande au routeur d’analyser la requête actuelle et dexécuter la bonne action.
$router->dispatch($_SERVER['REQUEST_URI'], $_SERVER['REQUEST_METHOD']);