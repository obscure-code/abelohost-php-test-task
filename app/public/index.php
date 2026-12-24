<?php

declare(strict_types=1);

use App\Database\Database;
use App\Repository\CategoryRepository;
use App\Repository\PostRepository;
use ObscureCode\Exceptions\NotFoundException;
use Smarty\Smarty;

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../Router.php';

$config = include __DIR__ . '/../config.php';

$router = new Router(
    __DIR__ . '/include',
    $config,
);

$smarty = new Smarty();

$smarty->setTemplateDir('templates/');
$smarty->setCompileDir(dirname(__DIR__) . '/smarty/compile');
$smarty->setCacheDir(dirname(__DIR__) . '/smarty/cache');

$database = new Database(
    hostname: getenv('MYSQL_HOST'),
    username: getenv('MYSQL_USERNAME'),
    password: getenv('MYSQL_PASSWORD'),
    database: getenv('MYSQL_DATABASE'),
);

$pdo = $database->getPDO();
$postRepository = new PostRepository($pdo);
$categoryRepository = new CategoryRepository($pdo);

try {
    ob_start();
    $router->call(
        $_SERVER['SCRIPT_NAME'],
        [
            'smarty' => $smarty,
            'postRepository' => $postRepository,
            'categoryRepository' => $categoryRepository,
        ],
    );
} catch (NotFoundException $exception) {
    ob_clean();

    $router->call('error', [
        'message' => 'Not found',
    ]);
} finally {
    ob_end_flush();
}
