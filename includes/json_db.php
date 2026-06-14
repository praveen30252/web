<?php
/**
 * JSON Database Handler
 * Provides functions to read and write JSON data files
 */

class JsonDB {
    private static $data_dir = __DIR__ . '/../data/';
    
    /**
     * Read data from a JSON file
     */
    public static function read($file) {
        $filepath = self::$data_dir . $file . '.json';
        
        if (!file_exists($filepath)) {
            return [];
        }
        
        $content = file_get_contents($filepath);
        $data = json_decode($content, true);
        
        return $data ?: [];
    }
    
    /**
     * Write data to a JSON file
     */
    public static function write($file, $data) {
        $filepath = self::$data_dir . $file . '.json';
        
        // Ensure data directory exists
        if (!is_dir(self::$data_dir)) {
            mkdir(self::$data_dir, 0755, true);
        }
        
        $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        return file_put_contents($filepath, $json) !== false;
    }
    
    /**
     * Get next auto-increment ID
     */
    public static function getNextId($file) {
        $data = self::read($file);
        
        if (empty($data)) {
            return 1;
        }
        
        $max_id = 0;
        foreach ($data as $item) {
            if (isset($item['id']) && $item['id'] > $max_id) {
                $max_id = $item['id'];
            }
        }
        
        return $max_id + 1;
    }
    
    /**
     * Find item by ID
     */
    public static function findById($file, $id) {
        $data = self::read($file);
        
        foreach ($data as $item) {
            if (isset($item['id']) && $item['id'] == $id) {
                return $item;
            }
        }
        
        return null;
    }
    
    /**
     * Find items by field value
     */
    public static function findBy($file, $field, $value) {
        $data = self::read($file);
        $results = [];
        
        foreach ($data as $item) {
            if (isset($item[$field]) && $item[$field] == $value) {
                $results[] = $item;
            }
        }
        
        return $results;
    }
    
    /**
     * Find single item by field value
     */
    public static function findOneBy($file, $field, $value) {
        $data = self::read($file);
        
        foreach ($data as $item) {
            if (isset($item[$field]) && $item[$field] == $value) {
                return $item;
            }
        }
        
        return null;
    }
    
    /**
     * Insert new item
     */
    public static function insert($file, $item) {
        $data = self::read($file);
        
        // Add auto-increment ID if not set
        if (!isset($item['id'])) {
            $item['id'] = self::getNextId($file);
        }
        
        $data[] = $item;
        
        return self::write($file, $data) ? $item['id'] : false;
    }
    
    /**
     * Update item by ID
     */
    public static function update($file, $id, $updates) {
        $data = self::read($file);
        $updated = false;
        
        foreach ($data as $key => $item) {
            if (isset($item['id']) && $item['id'] == $id) {
                $data[$key] = array_merge($item, $updates);
                $updated = true;
                break;
            }
        }
        
        if ($updated) {
            return self::write($file, $data);
        }
        
        return false;
    }
    
    /**
     * Delete item by ID
     */
    public static function delete($file, $id) {
        $data = self::read($file);
        $new_data = [];
        $deleted = false;
        
        foreach ($data as $item) {
            if (isset($item['id']) && $item['id'] == $id) {
                $deleted = true;
                continue;
            }
            $new_data[] = $item;
        }
        
        if ($deleted) {
            return self::write($file, $new_data);
        }
        
        return false;
    }
    
    /**
     * Delete items by field value
     */
    public static function deleteBy($file, $field, $value) {
        $data = self::read($file);
        $new_data = [];
        $deleted = false;
        
        foreach ($data as $item) {
            if (isset($item[$field]) && $item[$field] == $value) {
                $deleted = true;
                continue;
            }
            $new_data[] = $item;
        }
        
        if ($deleted) {
            return self::write($file, $new_data);
        }
        
        return false;
    }
}
?>
