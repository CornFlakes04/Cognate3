<?php
require __DIR__ . '/../db.php';

try {
  $sql = "SELECT id, name, sku, price, date_added, categories,
                 short_description, specs, image_path, image_url, status, archived, created_at, updated_at
          FROM products
          ORDER BY id DESC";
  $rows = db()->query($sql)->fetchAll();

  // Normalize for frontend expected keys
  $items = array_map(function($r){
    return [
      'id'          => (int)$r['id'],
      'name'        => $r['name'],
      'sku'         => $r['sku'],
      'price'       => (float)$r['price'],
      'date_added'  => $r['date_added'],
      'categories'  => $r['categories'],
      'short_description' => $r['short_description'],
      'specs'       => $r['specs'],
      // Frontend expects "image". Prefer explicit image_url, fall back to image_path, else empty
      'image'       => !empty($r['image_url']) ? $r['image_url'] : (!empty($r['image_path']) ? $r['image_path'] : ''),
      // new fields for UI filtering/status
      'status'      => (!empty($r['status']) ? $r['status'] : 'active'),
      'archived'    => isset($r['archived']) ? (int)$r['archived'] : 0,
      // keep timestamps if front-end or debugging need them
      'created_at'  => $r['created_at'] ?? null,
      'updated_at'  => $r['updated_at'] ?? null,
    ];
  }, $rows);

  json_out(200, ['ok'=>true, 'items'=>$items]);
} catch (Throwable $e) {
  // For debugging: return the actual error message so you can see what's failing.
  // Remove or sanitize this message in production.
  json_out(500, ['ok'=>false, 'message'=>'List failed: ' . $e->getMessage()]);
}
