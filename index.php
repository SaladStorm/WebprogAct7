<?php
$items = [
    ['name' => 'Virgin Mojito',   'category' => 'Citrus & Herbal',  'price' => 195,  'stock' => 25],
    ['name' => 'Shirley Temple','category' => 'Classic & Retro','price' => 165,  'stock' => 12],
    ['name' => 'Cucumber Mint Cooler',       'category' => 'Refreshing & Crisp',  'price' => 185,  'stock' => 4],
    ['name' => 'Hibiscus Berry Fizz',    'category' => 'Floral & Fruity',   'price' => 210,  'stock' => 0],
    ['name' => 'Spicy Mango Margarita',   'category' => 'Tropical & Spicy',       'price' => 240,   'stock' => 3],
    ['name' => 'Espresso Tonic','category' => 'Coffee & Bitter',       'price' => 260,   'stock' => 18],
    ['name' => 'Smoked Rosemary Paloma',      'category' => 'Savory & Citrus',   'price' => 295,  'stock' => 9],
];

function formatPrice($amount) {
    return '₱' . number_format($amount, 2);
}

function getTotalAvailableItems(array $items) {
    $total = 0;
    foreach ($items as $item) {
        $total += $item['stock'];
    }
    return $total;
}

function getTotalInventoryValue(array $items) {
    $total = 0;
    foreach ($items as $item) {
        $total += $item['price'] * $item['stock'];
    }
    return $total;
}

$pageTitle = 'Mocktailwind Menu';
require 'header.php';
?>

<main class="max-w-6xl mx-auto px-4 py-10 w-full">

  <h1 class="display text-4xl sm:text-5xl font-extrabold text-slate-900">Today's menu</h1>
  <p class="mt-2 text-slate-600">What's on the counter right now, and how much is left.</p>

  <section class="mt-6 grid gap-4 sm:grid-cols-2">
    <div class="rounded-md bg-white border border-slate-300 p-4">
      <p class="text-sm text-slate-500">Total available items</p>
      <p class="display text-3xl font-extrabold"><?= getTotalAvailableItems($items) ?></p>
    </div>
    <div class="rounded-md bg-white border border-slate-300 p-4">
      <p class="text-sm text-slate-500">Total inventory value</p>
      <p class="display text-3xl font-extrabold"><?= formatPrice(getTotalInventoryValue($items)) ?></p>
    </div>
  </section>

  <section class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
    <?php foreach ($items as $item): ?>
      <?php
        if ($item['stock'] === 0) {
            $badgeText  = 'Out of Stock';
            $badgeClass = 'bg-red-100 text-red-800';
        } elseif ($item['stock'] <= 5) {
            $badgeText  = 'Low Stock';
            $badgeClass = 'bg-amber-100 text-amber-800';
        } else {
            $badgeText  = 'In Stock';
            $badgeClass = 'bg-green-100 text-green-800';
        }
      ?>
      <article class="rounded-md bg-white border border-slate-300 p-5 flex flex-col">
        <p class="text-sm text-slate-500"><?= htmlspecialchars($item['category']) ?></p>
        <h2 class="display text-xl font-extrabold mt-1"><?= htmlspecialchars($item['name']) ?></h2>
        <p class="mt-3 text-2xl font-bold"><?= formatPrice($item['price']) ?></p>
        <div class="mt-4 flex items-center justify-between">
          <span class="px-2.5 py-1 rounded-full text-xs font-bold <?= $badgeClass ?>"><?= $badgeText ?></span>
          <span class="text-sm text-slate-500"><?= $item['stock'] ?> left</span>
        </div>
      </article>
    <?php endforeach; ?>
  </section>

</main>

<?php require 'footer.php'; ?>