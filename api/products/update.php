<?php
require __DIR__ . '/../db.php';
header('Content-Type: application/json; charset=utf-8');

try {
    $raw = file_get_contents('php://input');
    $data = json_decode($raw, true);
    if (!is_array($data)) throw new Exception('Invalid JSON');

    $id = isset($data['id']) ? (int)$data['id'] : 0;
    if ($id <= 0) throw new Exception('Missing id');

    // Normalize description field(s)
    $desc = $data['short_description'] ?? $data['short_desc'] ?? $data['description'] ?? null;

    $pdo = db();

    // Build an update list dynamically but always include short_description for compatibility
    $fields = [
      'name' => $data['name'] ?? null,
      'sku' => $data['sku'] ?? null,
      'price' => isset($data['price']) ? (is_numeric($data['price']) ? $data['price'] : 0) : null,
      'date_added' => $data['date_added'] ?? null,
      'categories' => $data['categories'] ?? null,
      'short_description' => $desc,
      'short_desc' => $desc,
      'specs' => $data['specs'] ?? null,
      'image_url' => $data['image_url'] ?? ($data['image'] ?? null),
      'image_path' => $data['image_path'] ?? ($data['image'] ?? null),
      'status' => $data['status'] ?? null,
      'archived' => isset($data['archived']) ? (int)$data['archived'] : null
    ];

    $sets = [];
    $params = [];
    foreach ($fields as $k => $v) {
      if ($v !== null) {
        $sets[] = "`$k` = :$k";
        $params[":$k"] = $v;
      }
    }
    if (empty($sets)) throw new Exception('Nothing to update');

    $params[':id'] = $id;
    $sql = "UPDATE products SET " . implode(', ', $sets) . ", updated_at = NOW() WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);

    // return the updated row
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
