<?php
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($pageTitle ?? 'Catalog') ?></title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@600;800&family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">
  <style>
    body { font-family: 'DM Sans', system-ui, sans-serif; }
    .display { font-family: 'Bricolage Grotesque', 'DM Sans', sans-serif; }
  </style>
</head>
<body class="bg-stone-100 text-slate-800 min-h-screen flex flex-col">

<header class="bg-slate-900 text-stone-100">
  <div class="max-w-6xl mx-auto px-4 py-5 flex items-center justify-between">
    <a href="index.php" class="display text-2xl font-extrabold tracking-tight">Mocktailwind</a>
    <span class="text-sm text-slate-300">Mixed in Taguig</span>
  </div>
</header>