<?php
require __DIR__ . '/../db.php';
header('Content-Type: application/json; charset=utf-8');

try {
    $raw = file_get_contents('php://input');
    $data = json_decode($raw, true);
    if (!is_array($data)) throw new Exception('Invalid JSON');

    // Normalize description field(s)
    $desc = $data['short_description'] ?? $data['short_desc'] ?? $data['description'] ?? null;

    $pdo = db(); // using your db() helper from db.php

    $sql = "INSERT INTO products
      (name, sku, price, date_added, categories, short_description, short_desc, specs, image_url, image_path, status, archived, created_at, updated_at)
      VALUES
      (:name, :sku, :price, :date_added, :categories, :short_description, :short_desc, :specs, :image_url, :image_path, :status, :archived, NOW(), NOW())";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
      ':name' => $data['name'] ?? '',
      ':sku' => $data['sku'] ?? '',
      ':price' => is_numeric($data['price']) ? $data['price'] : 0,
      ':date_added' => $data['date_added'] ?? date('Y-m-d H:i:s'),
      ':categories' => $data['categories'] ?? null,
      ':short_description' => $desc,
      ':short_desc' => $desc,
      ':specs' => $data['specs'] ?? null,
      ':image_url' => $data['image_url'] ?? null,
      ':image_path' => $data['image_path'] ?? null,
      ':status' => $data['status'] ?? 'active',
      ':archived' => isset($data['archived']) ? (int)$data['archived'] : 0
    ]);

    $id = $pdo->lastInsertId();

    $stmt = $pdo->prepare("SELECT id, name, sku, price, date_added, categories,
                                  COALESCE(short_description, short_desc, '') AS short_description,
                                  specs, COALESCE(image_url, image_path, '') AS image, status, archived, created_at, updated_at
                           FROM products WHERE id = ? LIMIT 1");
    $stmt->execute([$id]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    json_out(200, ['ok' => true, 'item' => $row]);
} catch (Throwable $e) {
    json_out(400, ['ok' => false, 'message' => $e->getMessage()]);
}
