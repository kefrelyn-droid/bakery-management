<?php
// POST /api/cart.php  (product_id, qty, csrf) -> {ok, message, count}
require_once __DIR__ . '/../config.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') json_out(['ok'=>false,'message'=>'POST only.'], 405);
csrf_check(true);
[$ok, $msg] = add_to_cart($db, (int)($_POST['product_id'] ?? 0), (int)($_POST['qty'] ?? 1));
json_out(['ok'=>$ok,'message'=>$msg,'count'=>cart_count()], $ok ? 200 : 422);
