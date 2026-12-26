{extends file="layouts/base.tpl"}

{block name="content"}
    <nav class="breadcrumbs" aria-label="Breadcrumb">
        <a class="breadcrumbs__link" href="/">Home</a>
        <span class="breadcrumbs__sep">/</span>
        <span class="breadcrumbs__current">{$category->name}</span>
    </nav>

    <header class="category-header">
        <div class="category-header__info">
            <h1 class="category-header__title">{$category->name}</h1>
            <p class="category-header__description">{$category->description}</p>
        </div>

        <div class="sort-controls" aria-label="Sort articles">
            <span class="sort-controls__label">Sort by:</span>
            <a
                class="sort-controls__link{if $sort === 'date'} sort-controls__link--active{/if}"
                href="/category/{$category->slug}?sort=date"
            >Date</a>
            <a
                class="sort-controls__link{if $sort === 'views'} sort-controls__link--active{/if}"
                href="/category/{$category->slug}?sort=views"
            >Views</a>
        </div>
    </header>

    {if !$articles}
        <section class="empty-state">
            <p class="empty-state__text">No articles in this category yet.</p>
        </section>
    {else}
        <div class="articles-grid">
            {foreach $articles as $article}
                {include file="partials/article_card.tpl" article=$article}
            {/foreach}
        </div>

        {if $totalPages > 1}
            <nav class="pagination" aria-label="Pagination">
                {if $page > 1}
                    <a
                        class="pagination__link"
                        href="/category/{$category->slug}?sort={$sort}&amp;page={$page - 1}"
                    >&larr; Prev</a>
                {else}
                    <span class="pagination__link pagination__link--disabled">&larr; Prev</span>
                {/if}

                {for $p=1 to $totalPages}
                    <a
                        class="pagination__link{if $p === $page} pagination__link--active{/if}"
                        href="/category/{$category->slug}?sort={$sort}&amp;page={$p}"
                    >{$p}</a>
                {/for}

                {if $page < $totalPages}
                    <a
                        class="pagination__link"
                        href="/category/{$category->slug}?sort={$sort}&amp;page={$page + 1}"
                    >Next &rarr;</a>
                {else}
                    <span class="pagination__link pagination__link--disabled">Next &rarr;</span>
                {/if}
            </nav>
        {/if}
    {/if}
{/block}
