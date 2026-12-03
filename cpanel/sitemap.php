<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/db.php';
header('Content-Type: application/xml; charset=UTF-8');
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
<?php
$static = ['/','/about','/services','/projects','/industries','/capabilities','/equipment','/insights','/contact','/quote','/quality','/hse'];
foreach ($static as $u) echo "  <url><loc>" . htmlspecialchars(SITE_URL . $u) . "</loc></url>\n";
try {
  foreach (db()->query("SELECT slug FROM services WHERE published=1")->fetchAll() as $r) echo "  <url><loc>" . htmlspecialchars(SITE_URL . '/services/' . $r['slug']) . "</loc></url>\n";
  foreach (db()->query("SELECT slug FROM projects WHERE published=1")->fetchAll() as $r) echo "  <url><loc>" . htmlspecialchars(SITE_URL . '/projects/' . $r['slug']) . "</loc></url>\n";
  foreach (db()->query("SELECT slug FROM articles WHERE published=1")->fetchAll() as $r) echo "  <url><loc>" . htmlspecialchars(SITE_URL . '/insights/' . $r['slug']) . "</loc></url>\n";
} catch (Throwable $e) {}
?>
</urlset>
