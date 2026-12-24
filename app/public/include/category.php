<?php

declare(strict_types=1);

use App\Repository\CategoryRepository;
use App\Repository\PostRepository;
use ObscureCode\Exceptions\NotFoundException;
use Smarty\Smarty;

/** @var Smarty $smarty */
$smarty = $data['smarty'];

$sort = $_GET['sort'] ?? PostRepository::SORT_DATE;
$direction = $_GET['direction'] ?? PostRepository::SORT_DESC;
$page = (int) ($_GET['page'] ?? 1);
$perPage = 10;

// Валидация сортировки
if (!in_array($sort, [
    PostRepository::SORT_DATE,
    PostRepository::SORT_VIEWS
], true)) {
    $sort = PostRepository::SORT_DATE;
}

// Валидация направления
$direction = strtoupper($direction);

if (!in_array($direction, [
    PostRepository::SORT_DESC,
    PostRepository::SORT_ASC
], true)) {
    $direction = PostRepository::SORT_DESC;
}

/** @var PostRepository $postRepository */
$postRepository = $data['postRepository'];


/** @var CategoryRepository $categoryRepository */
$categoryRepository = $data['categoryRepository'];

if (!isset($params[0])) {
    throw new NotFoundException();
}

$categoryId = (int) $params[0];

$category = $categoryRepository->findById($categoryId);

if ($category === null) {
    throw new NotFoundException();
}

// Данные пагинации
$totalPosts = $postRepository->countPostsByCategory($categoryId);
$totalPages = (int) ceil($totalPosts / $perPage);
$page = max(1, $page);

$posts = $postRepository->findPostsByCategory(
    categoryId: $categoryId,
    page: $page,
    perPage: $perPage,
    sort: $sort,
    sortDirection: $direction
);

$smarty->assign('category', $category);
$smarty->assign('posts', $posts);
$smarty->assign('sort', $sort);
$smarty->assign('direction', $direction);
$smarty->assign('page', $page);
$smarty->assign('totalPages', $totalPages);

$smarty->display('category.tpl');