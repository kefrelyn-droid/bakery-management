<?php
// GET /api/products.php            -> all active products as JSON
// GET /api/products.php?category=Bread&q=roll
require_once __DIR__ . '/../config.php';
if ($_SERVER['REQUEST_METHOD'] !== 'GET') json_out(['ok'=>false,'message'=>'GET only.'], 405);
$sql = 'SELECT p.product_id AS id, p.product_name AS name, p.price, p.stock_qty AS stock, c.category_name AS category
        FROM products p JOIN categories c USING(category_id) WHERE p.is_active=1';
$types = ''; $args = [];
$cat = trim((string)($_GET['category'] ?? '')); $q = trim((string)($_GET['q'] ?? ''));
if ($cat !== '') { $sql .= ' AND c.category_name=?';       $types .= 's'; $args[] = $cat; }
if ($q   !== '') { $sql .= ' AND p.product_name LIKE ?';   $types .= 's'; $args[] = "%$q%"; }
$s = $db->prepare($sql . ' ORDER BY c.category_name, p.product_name');
if ($args) $s->bind_param($types, ...$args);
$s->execute();
$rows = array_map(fn($r) => ['id'=>(int)$r['id'],'name'=>$r['name'],'price'=>(float)$r['price'],
                              'stock'=>(int)$r['stock'],'category'=>$r['category']],
                  $s->get_result()->fetch_all(MYSQLI_ASSOC));
json_out(['ok'=>true,'count'=>count($rows),'products'=>$rows]);
