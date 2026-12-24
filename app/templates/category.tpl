<main class="main">
    <div class="container">

        <section class="category category-page">

            {* Заголовок и описание категории *}
            <div class="category-header">
                <h1>{$category.name|escape}</h1>
            </div>

            <div class="category-description">
                {$category.description|escape}
            </div>

            {* Сортировка *}
            <div class="category-toolbar">
                <span>Сортировка:</span>

                <div class="category-sorting">
                    <a href="?sort=date&amp;direction=DESC"
                       class="{if $sort === 'date' && $direction === 'DESC'}active{/if}">
                        Сначала новые
                    </a>

                    <a href="?sort=date&amp;direction=ASC"
                       class="{if $sort === 'date' && $direction === 'ASC'}active{/if}">
                        Сначала старые
                    </a>

                    <a href="?sort=views&amp;direction=DESC"
                       class="{if $sort === 'views' && $direction === 'DESC'}active{/if}">
                        По популярности
                    </a>

                    <a href="?sort=views&amp;direction=ASC"
                       class="{if $sort === 'views' && $direction === 'ASC'}active{/if}">
                        Менее популярные
                    </a>
                </div>
            </div>

            {* Список статей *}
            {if $posts}
                <div class="posts-grid">

                    {foreach $posts as $post}
                        <article class="post">

                            <a class="post-image" href="/post/{$post.id}">
                                <img
                                        src="/{$post.image|escape}"
                                        alt="{$post.title|escape}"
                                        loading="lazy"
                                >
                            </a>

                            <div class="post-content">

                                <h3>
                                    <a href="/post/{$post.id}">
                                        {$post.title|escape}
                                    </a>
                                </h3>

                                <time>
                                    {$post.created_at|date_format:'%d.%m.%Y'}
                                </time>

                                <p>
                                    {$post.description|escape}
                                </p>

                                <div class="post-meta">
                                    <span>Просмотров: {$post.views}</span>
                                </div>

                                <a class="read-more" href="/post/{$post.id}">
                                    Читать далее
                                </a>

                            </div>
                        </article>
                    {/foreach}

                </div>

                {* Пагинация *}
                {if $totalPages > 1}
                    <nav class="pagination" aria-label="Страницы статей">

                        {* Назад *}
                        {if $page > 1}
                            <a href="?page={$page - 1}&amp;sort={$sort|escape}&amp;direction={$direction|escape}">
                                ← Назад
                            </a>
                        {else}
                            <span class="disabled">← Назад</span>
                        {/if}

                        {* Номера страниц *}
                        {assign var=previous value=0}

                        {for $i = 1 to $totalPages}
                            {if $i == 1
                            || $i == $totalPages
                            || ($i >= $page - 1 && $i <= $page + 1)}

                                {* Пропущенные страницы *}
                                {if $previous > 0 && $i > $previous + 1}
                                    <span class="pagination-dots">…</span>
                                {/if}

                                {if $i == $page}
                                    <span class="active" aria-current="page">
                                        {$i}
                                    </span>
                                {else}
                                    <a href="?page={$i}&amp;sort={$sort|escape}&amp;direction={$direction|escape}">
                                        {$i}
                                    </a>
                                {/if}

                                {assign var=previous value=$i}
                            {/if}
                        {/for}

                        {* Вперёд *}
                        {if $page < $totalPages}
                            <a href="?page={$page + 1}&amp;sort={$sort|escape}&amp;direction={$direction|escape}">
                                Вперёд →
                            </a>
                        {else}
                            <span class="disabled">Вперёд →</span>
                        {/if}

                    </nav>
                {/if}

            {else}
                <p class="empty-posts">
                    В этой категории пока нет статей.
                </p>
            {/if}

        </section>

    </div>
</main>