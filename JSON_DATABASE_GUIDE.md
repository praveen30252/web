# JSON Database System - Migration Guide

## Overview
This e-commerce application has been successfully migrated from MySQL to a JSON-based file storage system. All data is now stored in JSON files located in the `data/` directory.

## Data Structure

### Directory Layout
```
data/
├── products.json    # Product catalog
├── users.json       # User accounts
├── cart.json        # Shopping cart items
└── orders.json      # Order history
```

### JSON Files

#### products.json
Stores all product information including:
- id, name, description, price, image, stock, created_at

#### users.json
Stores user account data:
- id, username, email, password (hashed), created_at

#### cart.json
Stores shopping cart items:
- id, user_id, product_id, quantity

#### orders.json
Stores complete order information:
- id, user_id, total_amount, status, customer details, items array, created_at

## Key Features

### JsonDB Class (`includes/json_db.php`)
A comprehensive database handler providing:

- `read($file)` - Read all data from a JSON file
- `write($file, $data)` - Write data to a JSON file
- `findById($file, $id)` - Find single item by ID
- `findBy($file, $field, $value)` - Find multiple items by field
- `findOneBy($file, $field, $value)` - Find single item by field
- `insert($file, $item)` - Insert new item with auto-increment ID
- `update($file, $id, $updates)` - Update existing item
- `delete($file, $id)` - Delete item by ID
- `deleteBy($file, $field, $value)` - Delete items by field value
- `getNextId($file)` - Get next auto-increment ID

## Migration Benefits

1. **No Database Server Required** - No MySQL installation or configuration needed
2. **Simple Setup** - Just ensure the `data/` directory has write permissions
3. **Easy Backup** - Simply copy the `data/` directory
4. **Portable** - Works on any PHP-enabled server
5. **Version Control Friendly** - JSON files can be tracked in Git
6. **No SQL Injection** - Eliminates SQL injection vulnerabilities

## Setup Instructions

1. Ensure PHP 7.0+ is installed
2. Set proper permissions on the data directory:
   ```bash
   chmod 755 data/
   chmod 644 data/*.json
   ```
3. Start your PHP server:
   ```bash
   php -S localhost:8000
   ```
4. Access the application at `http://localhost:8000`

## Security Considerations

- Passwords are hashed using PHP's `password_hash()` function
- Session-based authentication protects user data
- File permissions prevent unauthorized access
- Input validation on all user inputs

## Performance Notes

- Suitable for small to medium-sized applications
- For large datasets (1000+ products or users), consider:
  - Implementing caching
  - Adding indexing mechanisms
  - Migrating to a proper database system

## Troubleshooting

### Permission Errors
If you get permission errors, ensure the web server can write to the `data/` directory:
```bash
chmod 755 data/
chmod 644 data/*.json
```

### Empty Cart/Orders
If cart or orders appear empty, check:
1. User is logged in (session active)
2. JSON files are readable
3. File paths in `json_db.php` are correct

## API Endpoints

All endpoints remain the same:
- `actions/get_products.php` - Get all products
- `actions/signup_action.php` - User registration
- `actions/login_action.php` - User login
- `actions/add_to_cart.php` - Add item to cart
- `actions/get_cart.php` - Get cart items
- `actions/update_cart.php` - Update cart quantity
- `actions/remove_cart_item.php` - Remove cart item
- `actions/place_order.php` - Place order
- `actions/get_orders.php` - Get user orders
- `actions/cancel_order.php` - Cancel order
- `actions/reorder.php` - Reorder from previous order
- `actions/buy_now.php` - Quick buy
- `actions/check_session.php` - Check login status
- `actions/logout.php` - Logout user

## Development

To add new products, edit `data/products.json` directly or create an admin interface.

Example product entry:
```json
{
    "id": 6,
    "name": "New Product",
    "description": "Product description",
    "price": 999.00,
    "image": "product-image.jpg",
    "stock": 100,
    "created_at": "2024-05-13 10:00:00"
}
```

## Backup Strategy

Regular backups recommended:
```bash
# Backup all data
cp -r data/ backup/data_$(date +%Y%m%d)/

# Or use tar
tar -czf backup_$(date +%Y%m%d).tar.gz data/
```
