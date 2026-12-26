<article class="article-card">
    <a class="article-card__media" href="/article/{$article->slug}">
        {if $article->coverPath}
            <img class="article-card__image" src="{$article->coverPath}" alt="{$article->name}" loading="lazy">
        {else}
            <span class="article-card__placeholder">No image</span>
        {/if}
    </a>

    <h3 class="article-card__title">
        <a class="article-card__title-link" href="/article/{$article->slug}">{$article->name}</a>
    </h3>

    <time class="article-card__date" datetime="{$article->createdAt->format('Y-m-d')}">
        {$article->createdAt->format('F j, Y')}
    </time>

    <p class="article-card__excerpt">{$article->description}</p>

    <a class="article-card__more" href="/article/{$article->slug}">Continue Reading</a>
</article>
