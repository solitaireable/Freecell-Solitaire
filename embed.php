<?php
declare(strict_types=1);
/** @var array<string, mixed> $meta */
/** @var string $basePath */
/** @var string $content */
$esc = static fn (string $v): string => htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
$publicRoot = defined('PUBLIC_ROOT') ? PUBLIC_ROOT : (dirname(__DIR__, 3) . '/public');
$assetUrl = static function (string $relPath) use ($basePath, $publicRoot): string {
    $full = $publicRoot . $relPath;
    $ver = is_file($full) ? (string) @filemtime($full) : '1';
    return $basePath . $relPath . '?v=' . $ver;
};
$cssUrl = static function (string $relPath) use ($assetUrl, $publicRoot): string {
    $minPath = preg_replace('/\.css$/', '.min.css', $relPath);
    if (is_string($minPath) && is_file($publicRoot . $minPath)) {
        return $assetUrl($minPath);
    }
    return $assetUrl($relPath);
};
?>
<!DOCTYPE html>
<html lang="en" data-theme="classic-felt" data-card-size="standard" data-card-style="classic" data-reduced-motion="false">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= $esc((string) ($meta['title'] ?? 'Play Solitaire — Solitaireable')) ?></title>
  <meta name="robots" content="noindex,indexifembedded">
  <link rel="icon" href="<?= $esc($assetUrl('/favicon.ico')) ?>" sizes="any">
  <link rel="icon" type="image/svg+xml" href="<?= $esc($assetUrl('/assets/images/favicon.svg')) ?>">
  <link rel="stylesheet" href="<?= $esc($cssUrl('/assets/css/tokens.css')) ?>">
  <link rel="stylesheet" href="<?= $esc($cssUrl('/assets/css/themes.css')) ?>">
  <link rel="stylesheet" href="<?= $esc($cssUrl('/assets/css/layout.css')) ?>">
  <link rel="stylesheet" href="<?= $esc($cssUrl('/assets/css/embed.css')) ?>">
</head>
<body class="embed-body">
  <?= $content ?>
  <script type="module" src="<?= $esc($assetUrl('/assets/js/app.js')) ?>"></script>
</body>
</html>
