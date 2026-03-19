<?php
$search = strtolower(trim($_GET['query'] ?? ''));

// Define available categories and their pages
$categories = [
  'laptop' => 'laptops.php',
  'laptops' => 'laptops.php',
  'phone' => 'phones.php',
  'phones' => 'phones.php',
  'headphones' => 'headphones.php',
  'earphones' => 'headphones.php',
  'watch' => 'smartwatches.php',
  'smartwatch' => 'smartwatches.php',
  'gaming' => 'gaming.php',
  'console' => 'gaming.php',
];

// Match category
if (array_key_exists($search, $categories)) {
  header("Location: " . $categories[$search]);
  exit();
} else {
  // No match: stay on homepage and show message
  session_start();
  $_SESSION['search_error'] = "❌ No matching category found for '$search'.";
  header("Location: homepage.php");
  exit();
}
?>
