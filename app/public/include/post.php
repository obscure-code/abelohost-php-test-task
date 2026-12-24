<?php

declare(strict_types=1);

use App\Repository\PostRepository;
use ObscureCode\Exceptions\NotFoundException;
use Smarty\Smarty;

/** @var Smarty $smarty */
$smarty = $data['smarty'];

/** @var PostRepository $postRepository */
$postRepository = $data['postRepository'];

if (!isset($params[0])) {
    throw new NotFoundException();
}

$postId = (int) $params[0];

$postWithCategories = $postRepository->findPostAndCategoriesById($postId);
$relatedPosts = $postRepository->findRelatedPosts($postId);

if ($postWithCategories === null) {
    throw new NotFoundException();
}

$post = $postWithCategories[0];
unset($post['cid'], $post['cname'], $post['cdesc']);

$post['categories'] = [];

foreach ($postWithCategories as $row) {
    if ($row['cid'] !== null) {
        $post['categories'][] = [
            'id' => $row['cid'],
            'name' => $row['cname'],
            'description' => $row['cdesc'],
        ];
    }
}

$smarty->assign('post', $post);
$smarty->assign('relatedPosts', $relatedPosts);

$smarty->display('post.tpl');
