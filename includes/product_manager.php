<?php
/**
 * ProductManager - MySQL backed (PHP 7.4+ compatible)
 */
class ProductManager {

    public static function all() {
        $conn = db_connect();
        $result = $conn->query("SELECT * FROM products ORDER BY id ASC");
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    public static function find($id) {
        $conn = db_connect();
        $stmt = $conn->prepare("SELECT * FROM products WHERE id = ? LIMIT 1");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        return $row ? $row : null;
    }

    public static function search($q) {
        $conn = db_connect();
        $like = '%' . $conn->real_escape_string($q) . '%';
        $stmt = $conn->prepare("SELECT * FROM products WHERE title LIKE ? OR description LIKE ? ORDER BY id ASC");
        $stmt->bind_param("ss", $like, $like);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public static function byCategory($cat) {
        if ($cat === 'all') return self::all();
        $conn = db_connect();
        $stmt = $conn->prepare("SELECT * FROM products WHERE LOWER(category) = LOWER(?) ORDER BY id ASC");
        $stmt->bind_param("s", $cat);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public static function topRated($limit = 8) {
        $conn = db_connect();
        $stmt = $conn->prepare("SELECT * FROM products ORDER BY rating DESC LIMIT ?");
        $stmt->bind_param("i", $limit);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public static function create($data) {
        $conn     = db_connect();
        $title    = isset($data['title'])       ? $data['title']       : '';
        $name     = isset($data['name'])        ? $data['name']        : $title;
        $desc     = isset($data['description']) ? $data['description'] : '';
        $price    = (float)(isset($data['price'])    ? $data['price']    : 0);
        $category = isset($data['category'])    ? $data['category']    : '';
        $image    = isset($data['image'])       ? $data['image']       : '';
        $stock    = (int)(isset($data['stock'])    ? $data['stock']    : 0);
        $rating   = (float)(isset($data['rating'])   ? $data['rating']   : 0);
        $now      = date('Y-m-d H:i:s');
        $stmt = $conn->prepare(
            "INSERT INTO products (title, name, description, price, category, image, stock, rating, created_at)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
        );
        $stmt->bind_param("sssdssids", $title, $name, $desc, $price, $category, $image, $stock, $rating, $now);
        if ($stmt->execute()) return (int)$conn->insert_id;
        return false;
    }

    public static function update($id, $data) {
        $conn   = db_connect();
        $fields = array();
        $types  = '';
        $values = array();
        $map    = array(
            'title' => 's', 'name' => 's', 'description' => 's',
            'price' => 'd', 'category' => 's', 'image' => 's',
            'stock' => 'i', 'rating' => 'd'
        );
        foreach ($map as $f => $t) {
            if (array_key_exists($f, $data)) {
                $fields[] = "$f = ?";
                $types   .= $t;
                $values[] = $data[$f];
            }
        }
        if (empty($fields)) return false;
        $types   .= 'i';
        $values[] = $id;
        $stmt = $conn->prepare("UPDATE products SET " . implode(', ', $fields) . " WHERE id = ?");
        $stmt->bind_param($types, ...$values);
        return $stmt->execute();
    }

    public static function delete($id) {
        $conn = db_connect();
        $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public static function decrementStock($id, $qty) {
        $conn = db_connect();
        $stmt = $conn->prepare("UPDATE products SET stock = GREATEST(0, stock - ?) WHERE id = ?");
        $stmt->bind_param("ii", $qty, $id);
        return $stmt->execute();
    }

    public static function categories() {
        $conn   = db_connect();
        $result = $conn->query("SELECT DISTINCT category FROM products WHERE category != '' ORDER BY category ASC");
        return $result ? array_column($result->fetch_all(MYSQLI_ASSOC), 'category') : array();
    }

    public static function stats() {
        $conn     = db_connect();
        $total    = $conn->query("SELECT COUNT(*) FROM products")->fetch_row()[0];
        $lowStock = $conn->query("SELECT COUNT(*) FROM products WHERE stock < 10")->fetch_row()[0];
        return array('total' => (int)$total, 'low_stock' => (int)$lowStock);
    }
}
