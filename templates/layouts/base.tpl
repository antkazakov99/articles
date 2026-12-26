<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{$title}</title>
    <link rel="stylesheet" href="/css/app.css">
</head>
<body>
<header class="header">
    <div class="header__container">
        <a class="header__brand" href="/">Blogy.</a>
    </div>
</header>

<main class="main">
    <div class="main__container">
        {block name="content"}{/block}
    </div>
</main>

<footer class="footer">
    <div class="footer__container">
        <p class="footer__copy">Copyright &copy;2026. All Rights Reserved.</p>
    </div>
</footer>
</body>
</html>
