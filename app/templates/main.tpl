<div class="container">

    {foreach $categories as $category}
        <section class="category">

            <div class="category-header">
                <h2>{$category.name|escape}</h2>
                <a href="/category/{$category.id}" class="view-all">
                    Все статьи
                </a>
            </div>

            <div class="posts-grid">
                {foreach $category.posts as $post}
                    <article class="post">

                        <a href="/post/{$post.id}" class="post-image">
                            <img
                                    src="/{$post.image|escape}"
                                    alt="{$post.title|escape}"
                            >
                        </a>

                        <div class="post-content">
                            <h3>
                                <a href="/post/{$post.id}">
                                    {$post.title|escape}
                                </a>
                            </h3>

                            <p>
                                {$post.desc|escape}
                            </p>

                            <a
                                    href="/post/{$post.id}"
                                    class="read-more"
                            >
                                Читать
                            </a>
                        </div>

                    </article>
                {/foreach}
            </div>

        </section>
    {/foreach}

</div>