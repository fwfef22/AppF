<?php
require_once __DIR__ . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR . 'autoload.php';

$config = new \App\Service\Config();

$templating = new \App\Service\Templating();
$router = new \App\Service\Router();

$action = $_REQUEST['action'] ?? null;

switch ($action) {
    case 'post-index':
    case null:
        $controller = new \App\Controller\PostController();
        $view = $controller->indexAction($templating, $router);
        break;
    case 'post-create':
        $controller = new \App\Controller\PostController();
        $view = $controller->createAction($_REQUEST['post'] ?? null, $templating, $router);
        break;
    case 'post-edit':
        if (!isset($_REQUEST['id'])) {
            $view = 'Missing ID';
            break;
        }
        $controller = new \App\Controller\PostController();
        $view = $controller->editAction($_REQUEST['id'], $_REQUEST['post'] ?? null, $templating, $router);
        break;
    case 'post-show':
        if (!isset($_REQUEST['id'])) {
            $view = 'Missing ID';
            break;
        }
        $controller = new \App\Controller\PostController();
        $view = $controller->showAction($_REQUEST['id'], $templating, $router);
        break;
    case 'post-delete':
        if (!isset($_REQUEST['id'])) {
            $view = 'Missing ID';
            break;
        }
        $controller = new \App\Controller\PostController();
        $view = $controller->deleteAction($_REQUEST['id'], $router);
        break;

    // TASK CASES
    case 'task-index':
        $controller = new \App\Controller\TaskController();
        $view = $controller->indexAction($templating, $router);
        break;
    case 'task-show':
        if (!isset($_REQUEST['id'])) {
            $view = 'Missing ID';
            break;
        }
        $controller = new \App\Controller\TaskController();
        $view = $controller->showAction($_REQUEST['id'], $templating, $router);
        break;
    case 'task-create':
        $controller = new \App\Controller\TaskController();
        $view = $controller->createAction($_REQUEST['task'] ?? null, $templating, $router);
        break;
    case 'task-edit':
        if (!isset($_REQUEST['id'])) {
            $view = 'Missing ID';
            break;
        }
        $controller = new \App\Controller\TaskController();
        $view = $controller->editAction($_REQUEST['id'], $_REQUEST['task'] ?? null, $templating, $router);
        break;
    case 'task-delete':
        if (!isset($_REQUEST['id'])) {
            $view = 'Missing ID';
            break;
        }
        $controller = new \App\Controller\TaskController();
        $view = $controller->deleteAction($_REQUEST['id'], $router);
        break;

    case 'info':
        $controller = new \App\Controller\InfoController();
        $view = $controller->infoAction();
        break;
    default:
        $view = 'Not found';
        break;
}

if ($view) {
    echo $view;
}