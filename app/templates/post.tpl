<main class="main">
    <div class="container">

        <article class="post post-page">
            <div class="post-categories">
                {foreach $post.categories as $category}
                    <a href="/category/{$category.id}">
                        {$category.name|escape}
                    </a>
                {/foreach}
            </div>

            <h1 class="post-title">
                {$post.title|escape}
            </h1>

            <div class="post-meta">
                <time>{$post.created_at|date_format:'%d.%m.%Y'}</time>
                <span>Просмотров: {$post.views}</span>
            </div>

            <div class="post-page-image">
                <img src="/{$post.image|escape}" alt="{$post.title|escape}">
            </div>

            <div class="post-page-content">
                <p>{$post.content|escape|nl2br}</p>
            </div>
        </article>

        {if $relatedPosts}
            <section class="category related-posts">
                <div class="category-header">
                    <h2>Похожие статьи</h2>
                </div>

                <div class="posts-grid">
                    {foreach $relatedPosts as $relatedPost}
                        <article class="post">
                            <a
                                    class="post-image"
                                    href="/post/{$relatedPost.id}"
                            >
                                <img
                                        src="/{$relatedPost.image|escape}"
                                        alt="{$relatedPost.title|escape}"
                                        loading="lazy"
                                >
                            </a>

                            <div class="post-content">
                                <h3>
                                    <a href="/post/{$relatedPost.id}">
                                        {$relatedPost.title|escape}
                                    </a>
                                </h3>

                                <time datetime="{$relatedPost.created_at|date_format:'%Y-%m-%d'}">
                                    {$relatedPost.created_at|date_format:'%d.%m.%Y'}
                                </time>

                                <p>{$relatedPost.description|escape}</p>

                                <a
                                        class="read-more"
                                        href="/post/{$relatedPost.id}"
                                >
                                    Читать далее
                                </a>
                            </div>
                        </article>
                    {/foreach}
                </div>
            </section>
        {/if}

    </div>
</main>