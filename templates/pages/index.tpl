{extends file="layouts/base.tpl"}

{block name="content"}
    {if !$sections}
        <section class="empty-state">
            <h1 class="empty-state__title">No articles yet</h1>
            <p class="empty-state__text">Add categories and articles to see them here.</p>
        </section>
    {else}
        {foreach $sections as $section}
            <section class="category-section">
                <div class="category-section__header">
                    <h2 class="category-section__title">{$section.category->name}</h2>
                    <a class="category-section__all" href="/category/{$section.category->slug}">View All</a>
                </div>

                <div class="articles-grid">
                    {foreach $section.articles as $article}
                        {include file="partials/article_card.tpl" article=$article}
                    {/foreach}
                </div>
            </section>
        {/foreach}
    {/if}
{/block}
