<?php

declare(strict_types=1);

use App\Repository\CategoryRepository;
use Smarty\Smarty;

/** @var Smarty $smarty */
$smarty = $data['smarty'];

/** @var CategoryRepository $categoryRepository */
$categoryRepository = $data['categoryRepository'];

$categoriesWithPosts = $categoryRepository->findCategoriesWithPosts();

$categories = [];

foreach ($categoriesWithPosts as $row) {
    $cid = $row['cid'];

    if (!isset($categories[$cid])) {
        $categories[$cid] = [
            'id' => $row['cid'],
            'name' => $row['cname'],
            'posts' => [],
        ];
    }

    $categories[$cid]['posts'][] = [
        'id' => $row['pid'],
        'image' => $row['pimage'],
        'title' => $row['ptitle'],
        'desc' => $row['pdesc'],
    ];
}

$smarty->assign('categories', $categories);
$smarty->display('main.tpl');
