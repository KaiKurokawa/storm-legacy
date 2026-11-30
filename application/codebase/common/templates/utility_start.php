<?php
require_once __DIR__ . '/../helpers/presentation.php';
header('Content-Type: text/html; charset=utf-8');
$utilityBack = isset($utilityBack) ? $utilityBack : '/bulletins/pages/warning.php';
?>
<!DOCTYPE html>
<html lang="ru"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= uiText($utilityTitle) ?></title><link rel="stylesheet" href="/data/static/styles/style.css"></head>
<body class="app-shell ui-page utility-page">
<?php require __DIR__ . '/header.php'; ?>
<main id="content">
<div class="page-heading"><p class="page-heading__eyebrow"><?= uiText(isset($utilitySection) ? $utilitySection : 'Бюллетени') ?></p><h1><?= uiText($utilityTitle) ?></h1><?php if (!empty($utilityDescription)): ?><p><?= uiText($utilityDescription) ?></p><?php endif; ?></div>
<div class="page-toolbar"><a class="ui-button" href="<?= uiText($utilityBack) ?>">Вернуться в раздел</a></div>
