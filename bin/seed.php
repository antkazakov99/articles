<?php

declare(strict_types=1);

use Articles\Database;
use Articles\Repository\ArticleRepository;
use Articles\Repository\CategoryRepository;

require_once __DIR__ . '/../vendor/autoload.php';

$fresh = in_array('--fresh', $argv, true);

$db = Database::fromEnv();
$categoryRepo = new CategoryRepository($db);
$articleRepo = new ArticleRepository($db);

$categoriesData = [
    [
        'slug' => 'design',
        'name' => 'Design',
        'description' => 'Visual systems, typography, layout craft, and practical UI patterns for modern web interfaces.',
    ],
    [
        'slug' => 'engineering',
        'name' => 'Engineering',
        'description' => 'Clean PHP architecture, relational databases, performance tuning, and resilient backend design.',
    ],
    [
        'slug' => 'lifestyle',
        'name' => 'Lifestyle',
        'description' => 'Minimalism, daily rituals, workspace ergonomics, and sustainable focus for creative work.',
    ],
    [
        'slug' => 'coffee-and-craft',
        'name' => 'Coffee & Craft',
        'description' => 'Brewing fundamentals, roasting profiles, and stories from independent makers and studios.',
    ],
];

$articlesData = [
    [
        'slug' => 'minimalist-editorial-grids',
        'name' => 'Designing Minimalist Editorial Grids That Breathe',
        'description' => 'How generous whitespace, clear typographic hierarchy, and restrained color palettes make long-form reading effortless.',
        'cover' => '/images/cover-1.svg',
        'categories' => ['design'],
        'days_ago' => 1,
        'views' => 412,
    ],
    [
        'slug' => 'color-contrast-in-ui',
        'name' => 'Practical Color Contrast for Calm Interfaces',
        'description' => 'Balancing muted slate headers with crisp white surfaces while keeping every link and caption accessible.',
        'cover' => '/images/cover-2.svg',
        'categories' => ['design', 'lifestyle'],
        'days_ago' => 4,
        'views' => 289,
    ],
    [
        'slug' => 'typography-scale-systems',
        'name' => 'Building a Modular Typography Scale from Scratch',
        'description' => 'Choosing line-heights, measure widths, and heading proportions that work equally well on desktop and mobile.',
        'cover' => '/images/cover-3.svg',
        'categories' => ['design'],
        'days_ago' => 7,
        'views' => 530,
    ],
    [
        'slug' => 'card-layouts-without-clutter',
        'name' => 'Card Layouts Without Visual Clutter',
        'description' => 'Why dropping heavy shadows and borders in favor of consistent aspect ratios produces cleaner article feeds.',
        'cover' => '/images/cover-4.svg',
        'categories' => ['design', 'engineering'],
        'days_ago' => 11,
        'views' => 176,
    ],
    [
        'slug' => 'scss-architecture-small-teams',
        'name' => 'Keeping SCSS Maintainable in Small Projects',
        'description' => 'Structuring variables, mixins, and component blocks without falling into deep selector nesting traps.',
        'cover' => '/images/cover-5.svg',
        'categories' => ['design', 'engineering'],
        'days_ago' => 15,
        'views' => 348,
    ],
    [
        'slug' => 'pure-php-routing-fundamentals',
        'name' => 'Clean Routing in Pure PHP Without a Framework',
        'description' => 'A compact front-controller pattern using path segments, strict types, and zero magic.',
        'cover' => '/images/cover-2.svg',
        'categories' => ['engineering'],
        'days_ago' => 2,
        'views' => 625,
    ],
    [
        'slug' => 'mysql-window-functions-in-practice',
        'name' => 'Solving Top-N Per Group Queries with MySQL Window Functions',
        'description' => 'Using ROW_NUMBER() OVER (PARTITION BY ...) to fetch the latest posts per category in a single query.',
        'cover' => '/images/cover-6.svg',
        'categories' => ['engineering'],
        'days_ago' => 5,
        'views' => 842,
    ],
    [
        'slug' => 'pdo-prepared-statements-deep-dive',
        'name' => 'Prepared Statements and Type Safety in PDO',
        'description' => 'Why explicit parameter typing matters for LIMIT and OFFSET and how to keep queries safe.',
        'cover' => '/images/cover-4.svg',
        'categories' => ['engineering'],
        'days_ago' => 9,
        'views' => 514,
    ],
    [
        'slug' => 'many-to-many-indexing-mysql',
        'name' => 'Indexing Many-to-Many Pivot Tables in InnoDB',
        'description' => 'Understanding composite primary keys, foreign key indexes, and query plans for category joins.',
        'cover' => '/images/cover-1.svg',
        'categories' => ['engineering'],
        'days_ago' => 14,
        'views' => 390,
    ],
    [
        'slug' => 'docker-compose-php-nginx',
        'name' => 'A Lean Docker Compose Setup for PHP-FPM and Nginx',
        'description' => 'Healthchecks, read-only public mounts, and reproducible local environments with minimal configuration.',
        'cover' => '/images/cover-5.svg',
        'categories' => ['engineering', 'lifestyle'],
        'days_ago' => 19,
        'views' => 461,
    ],
    [
        'slug' => 'quiet-morning-routines',
        'name' => 'Quiet Morning Routines Before Opening Your Laptop',
        'description' => 'Simple habits that protect the first hour of the day for clear thinking instead of reactive scrolling.',
        'cover' => '/images/cover-3.svg',
        'categories' => ['lifestyle', 'coffee-and-craft'],
        'days_ago' => 3,
        'views' => 274,
    ],
    [
        'slug' => 'desk-ergonomics-essentials',
        'name' => 'Desk Ergonomics: Small Adjustments That Actually Matter',
        'description' => 'Monitor height, natural lighting, and cable discipline for long coding and writing sessions.',
        'cover' => '/images/cover-1.svg',
        'categories' => ['lifestyle'],
        'days_ago' => 8,
        'views' => 198,
    ],
    [
        'slug' => 'analog-notebooks-for-developers',
        'name' => 'Why Paper Notebooks Still Beat Digital Scratchpads',
        'description' => 'Sketching database schemas, page layouts, and daily priorities away from browser tabs.',
        'cover' => '/images/cover-4.svg',
        'categories' => ['lifestyle', 'design'],
        'days_ago' => 13,
        'views' => 315,
    ],
    [
        'slug' => 'sustainable-pace-deep-work',
        'name' => 'Finding a Sustainable Pace for Deep Technical Work',
        'description' => 'Why three focused hours consistently outperform ten fragmented ones over the course of a month.',
        'cover' => '/images/cover-6.svg',
        'categories' => ['lifestyle', 'engineering'],
        'days_ago' => 18,
        'views' => 487,
    ],
    [
        'slug' => 'digital-declutter-checklist',
        'name' => 'A Weekend Digital Declutter Checklist',
        'description' => 'Trimming notifications, bookmarks, and unused tools to restore calm to your daily workspace.',
        'cover' => '/images/cover-2.svg',
        'categories' => ['lifestyle'],
        'days_ago' => 23,
        'views' => 143,
    ],
    [
        'slug' => 'dialing-in-espresso-grind',
        'name' => 'Dialing In Espresso Grind Size Without Guesswork',
        'description' => 'How dose, yield, and extraction time interact when tuning a fresh bag of medium-roast beans.',
        'cover' => '/images/cover-5.svg',
        'categories' => ['coffee-and-craft'],
        'days_ago' => 1,
        'views' => 589,
    ],
    [
        'slug' => 'pour-over-water-temperature',
        'name' => 'Water Chemistry and Temperature in Pour-Over Brewing',
        'description' => 'Why mineral balance and steady pour rates bring out clarity in washed single-origin coffees.',
        'cover' => '/images/cover-3.svg',
        'categories' => ['coffee-and-craft'],
        'days_ago' => 6,
        'views' => 322,
    ],
    [
        'slug' => 'ceramic-drippers-vs-glass',
        'name' => 'Ceramic vs. Glass Drippers: Heat Retention Compared',
        'description' => 'Measuring slurry temperature across common brewing vessels and what you can actually taste in the cup.',
        'cover' => '/images/cover-6.svg',
        'categories' => ['coffee-and-craft', 'design'],
        'days_ago' => 12,
        'views' => 245,
    ],
    [
        'slug' => 'small-batch-roasting-notes',
        'name' => 'Reading Small-Batch Roasting Notes Like a Pro',
        'description' => 'Separating helpful origin and processing clues from poetic tasting-note fluff on coffee bags.',
        'cover' => '/images/cover-1.svg',
        'categories' => ['coffee-and-craft'],
        'days_ago' => 17,
        'views' => 410,
    ],
    [
        'slug' => 'home-coffee-bar-layout',
        'name' => 'Organizing a Compact Home Coffee Bar',
        'description' => 'Workflow tips for grinder placement, scales, and storage when counter space is limited.',
        'cover' => '/images/cover-4.svg',
        'categories' => ['coffee-and-craft', 'lifestyle'],
        'days_ago' => 21,
        'views' => 368,
    ],
    [
        'slug' => 'responsive-images-web-perf',
        'name' => 'Fast Editorial Photography with Aspect-Ratio Boxes',
        'description' => 'Preventing layout shift and keeping image grids crisp across retina displays without heavy scripts.',
        'cover' => '/images/cover-2.svg',
        'categories' => ['design', 'engineering'],
        'days_ago' => 25,
        'views' => 294,
    ],
    [
        'slug' => 'pagination-ux-patterns',
        'name' => 'Designing Clear Pagination for Content Archives',
        'description' => 'Why numbered pages with preserved sort parameters remain the most predictable navigation pattern for blogs.',
        'cover' => '/images/cover-6.svg',
        'categories' => ['design', 'engineering'],
        'days_ago' => 28,
        'views' => 215,
    ],
    [
        'slug' => 'espresso-tamping-consistency',
        'name' => 'Tamping Consistency and Puck Preparation Basics',
        'description' => 'Simple steps to eliminate channeling and pull repeatable shots every morning.',
        'cover' => '/images/cover-5.svg',
        'categories' => ['coffee-and-craft'],
        'days_ago' => 30,
        'views' => 478,
    ],
    [
        'slug' => 'writing-clear-technical-notes',
        'name' => 'Writing Technical Notes Your Future Self Will Thank You For',
        'description' => 'Structuring explanations with concrete examples, trade-offs, and concise summaries.',
        'cover' => '/images/cover-3.svg',
        'categories' => ['engineering', 'lifestyle'],
        'days_ago' => 33,
        'views' => 352,
    ],
];

$paragraphs = [
    'Good systems rarely start from complexity. They emerge when every component has a single, obvious responsibility and unnecessary decoration is stripped away until only the essential structure remains.',
    'When you look closely at durable interfaces and maintainable codebases, you see the same pattern: consistent spacing, predictable naming, and deliberate constraints. Rather than trying to anticipate every hypothetical requirement, the best approach is to make the common path crystal clear.',
    'In practice, small details compound quickly. A well-chosen database index, an honest error message, or a balanced typographic rhythm makes the entire experience feel calm and intentional—both for the reader and for the developer maintaining it months later.',
    'Start with solid fundamentals, measure what actually matters, and refine iteratively. Simplicity is not the absence of thought; it is the result of editing until nothing extraneous is left.',
];

$existingCount = (int) ($db->fetchOne('SELECT COUNT(*) AS total FROM categories')['total'] ?? 0);
if ($existingCount > 0 && !$fresh) {
    echo "Database already contains {$existingCount} categories. Run with --fresh to reset and re-seed.\n";
    exit(0);
}

$db->transaction(function (Database $db) use (
    $fresh,
    $categoriesData,
    $articlesData,
    $paragraphs,
    $categoryRepo,
    $articleRepo
): void {
    if ($fresh) {
        $db->execute('DELETE FROM articles_categories');
        $db->execute('DELETE FROM articles');
        $db->execute('DELETE FROM categories');
    }

    $categoryIds = [];
    foreach ($categoriesData as $category) {
        $categoryIds[$category['slug']] = $categoryRepo->create(
            $category['slug'],
            $category['name'],
            $category['description'],
        );
    }

    $content = implode("\n\n", $paragraphs);
    $now = new DateTimeImmutable('now');

    foreach ($articlesData as $index => $item) {
        $createdAt = $now
            ->modify("-{$item['days_ago']} days")
            ->setTime(10 + ($index % 9), ($index * 7) % 60, 0)
            ->format('Y-m-d H:i:s');

        $articleId = $articleRepo->create(
            slug: $item['slug'],
            name: $item['name'],
            description: $item['description'],
            content: $content,
            views: $item['views'],
            createdAt: $createdAt,
            coverPath: $item['cover'],
        );

        $linkedCategoryIds = array_map(
            static fn (string $slug): int => $categoryIds[$slug],
            $item['categories'],
        );
        $articleRepo->attachCategories($articleId, $linkedCategoryIds);
    }
});

echo sprintf(
    "Seeded %d categories and %d articles.\n",
    count($categoriesData),
    count($articlesData),
);
