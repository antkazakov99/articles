{extends file="layouts/base.tpl"}

{block name="content"}
    {$categories = $article->getCategories()}

    <nav class="breadcrumbs" aria-label="Breadcrumb">
        <a class="breadcrumbs__link" href="/">Home</a>
        {if $categories}
            {$primaryCategory = $categories[0]}
            <span class="breadcrumbs__sep">/</span>
            <a class="breadcrumbs__link" href="/category/{$primaryCategory->slug}">
                {$primaryCategory->name}
            </a>
        {/if}
        <span class="breadcrumbs__sep">/</span>
        <span class="breadcrumbs__current">{$article->name}</span>
    </nav>

    <article class="article">
        <header class="article__header">
            {if $categories}
                <div class="article__categories">
                    {foreach $categories as $category}
                        <a class="article__tag" href="/category/{$category->slug}">{$category->name}</a>
                    {/foreach}
                </div>
            {/if}

            <h1 class="article__title">{$article->name}</h1>

            <div class="article__meta">
                <time datetime="{$article->createdAt->format('Y-m-d')}">
                    {$article->createdAt->format('F j, Y')}
                </time>
                <span>&middot;</span>
                <span>{$article->getViews()} views</span>
            </div>

            <p class="article__lead">{$article->description}</p>
        </header>

        {if $article->coverPath}
            <figure class="article__cover">
                <img class="article__image" src="{$article->coverPath}" alt="{$article->name}">
            </figure>
        {/if}

        <div class="article__body">
            {foreach $article->content|replace:"\r\n":"\n"|split:"\n" as $line}
                {if $line !== ''}
                    <p>{$line}</p>
                {/if}
            {/foreach}
        </div>
    </article>

    {if $similarArticles}
        <section class="category-section">
            <div class="category-section__header">
                <h2 class="category-section__title">Similar Articles</h2>
            </div>

            <div class="articles-grid">
                {foreach $similarArticles as $similar}
                    {include file="partials/article_card.tpl" article=$similar}
                {/foreach}
            </div>
        </section>
    {/if}
{/block}
