<?php
// api/products/delete.php (debug + soft-delete)
/** EDIT nothing here unless DB creds differ from db.php usage.
 *  This expects your db()-> helper (require db.php) to exist;
 *  if not, replace with PDO instantiation.
 */
require __DIR__ . '/../db.php';
file_put_contents('/tmp/products_delete_debug.log', "[".date('c')."] called\n", FILE_APPEND);

$input_raw = file_get_contents('php://input');
file_put_contents('/tmp/products_delete_debug.log', "RAW_BODY: " . substr($input_raw,0,4000) . "\n", FILE_APPEND);
$input = json_decode($input_raw, true) ?: [];
$id = (int)($input['id'] ?? 0);
$permanent = !empty($input['permanent']) ? true : false;

if ($id <= 0) {
  $msg = 'Invalid id';
  file_put_contents('/tmp/products_delete_debug.log', "ERR: $msg\n", FILE_APPEND);
  json_out(400, ['ok'=>false,'message'=>$msg]);
  exit;
}

try {
  $st = db()->prepare("SELECT id, image_path, image_url, status, archived FROM products WHERE id=:id LIMIT 1");
  $st->execute([':id'=>$id]);
  $row = $st->fetch();

  file_put_contents('/tmp/products_delete_debug.log', "FOUND_ROW: " . json_encode($row) . "\n", FILE_APPEND);

  if ($permanent) {
    $del = db()->prepare("DELETE FROM products WHERE id=:id");
    $del->execute([':id'=>$id]);
    file_put_contents('/tmp/products_delete_debug.log', "HARD DELETE executed rows=" . $del->rowCount() . "\n", FILE_APPEND);

    // attempt removing file (safe)
    if ($row && !empty($row['image_path'])) {
      $rel = preg_replace('#^/Cognate3/#', '', $row['image_path']);
      $file = realpath(__DIR__ . '/..' . DIRECTORY_SEPARATOR . $rel);
      $uploadsDir = realpath(__DIR__ . '/..' . DIRECTORY_SEPARATOR . 'uploads');
      file_put_contents('/tmp/products_delete_debug.log', "file candidate: $file uploadsDir: $uploadsDir\n", FILE_APPEND);
      if ($file && $uploadsDir && str_starts_with($file, $uploadsDir) && is_file($file)) {
        @unlink($file);
        file_put_contents('/tmp/products_delete_debug.log', "file unlinked\n", FILE_APPEND);
      }
    }

    json_out(200, ['ok'=>true,'message'=>'Deleted']);
    exit;
  }

  // soft delete (archive)
  $up = db()->prepare("UPDATE products SET status = :status, archived = :archived, updated_at = NOW() WHERE id = :id");
  $up->execute([':status' => 'archived', ':archived' => 1, ':id' => $id]);
  file_put_contents('/tmp/products_delete_debug.log', "SOFT UPDATE rows=" . $up->rowCount() . "\n", FILE_APPEND);

  $s2 = db()->prepare("SELECT id, name, sku, price, date_added, categories, short_description, specs, COALESCE(image_url,image_path,'') AS image, status, archived FROM products WHERE id = :id LIMIT 1");
  $s2->execute([':id'=>$id]);
  $item = $s2->fetch();

  file_put_contents('/tmp/products_delete_debug.log', "RETURN_ITEM: " . json_encode($item) . "\n", FILE_APPEND);

  json_out(200, ['ok'=>true,'item'=>$item,'message'=>'Archived']);
  exit;
} catch (Throwable $e) {
  file_put_contents('/tmp/products_delete_debug.log', "EXC: " . $e->getMessage() . "\n" . $e->getTraceAsString() . "\n", FILE_APPEND);
  json_out(500, ['ok'=>false,'message'=>$e->getMessage()]);
  exit;
}
