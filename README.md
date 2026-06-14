# Ayurvedic Wellness E-commerce Website

## 🎉 Major Update: JSON-Based Storage System

This e-commerce website has been **completely migrated** from MySQL to a **JSON-based file storage system**. No database server required!

## ✨ Key Features

- 🛍️ Complete e-commerce functionality
- 👤 User registration and authentication
- 🛒 Shopping cart management
- 📦 Order placement and tracking
- 💾 **JSON-based storage** (no MySQL needed!)
- 📱 Fully responsive design
- 🔒 Secure password hashing
- 🚀 Easy deployment

## 📋 System Requirements

- **PHP**: 7.0 or higher
- **Web Server**: Apache/Nginx or PHP built-in server
- **Browser**: Modern browser with JavaScript enabled
- **No Database Server Required!** ✅

## 🚀 Quick Start

### Option 1: Automated Setup (Recommended)

**Linux/Mac:**
```bash
./setup.sh
php -S localhost:8000
```

**Windows:**
```batch
setup.bat
php -S localhost:8000
```

### Option 2: Manual Setup

1. **Check PHP Installation**
```bash
php -v
# Should show PHP 7.0 or higher
```

2. **Set Permissions** (Linux/Mac only)
```bash
chmod 755 data/
chmod 644 data/*.json
```

3. **Start Server**
```bash
php -S localhost:8000
```

4. **Open Browser**
```
http://localhost:8000
```

## 📁 Project Structure

```
website/
├── data/                      # JSON data storage
│   ├── products.json          # Product catalog
│   ├── users.json             # User accounts
│   ├── cart.json              # Shopping carts
│   └── orders.json            # Order history
├── includes/                  # Core PHP files
│   ├── config.php             # Configuration
│   ├── json_db.php            # JSON database handler
│   └── auth.php               # Authentication
├── actions/                   # API endpoints (13 files)
│   ├── get_products.php
│   ├── login_action.php
│   ├── signup_action.php
│   ├── add_to_cart.php
│   ├── get_cart.php
│   ├── update_cart.php
│   ├── remove_cart_item.php
│   ├── place_order.php
│   ├── get_orders.php
│   ├── cancel_order.php
│   ├── reorder.php
│   ├── buy_now.php
│   └── check_session.php
├── pages/                     # HTML pages
│   ├── home.html
│   ├── login.html
│   ├── signup.html
│   ├── products.html
│   ├── cart.html
│   ├── checkout.html
│   └── orders.html
├── assets/                    # Static files
│   ├── css/                   # Stylesheets
│   ├── js/                    # JavaScript
│   └── images/                # Product images
├── setup.sh                   # Linux/Mac setup script
├── setup.bat                  # Windows setup script
├── .htaccess                  # Security configuration
├── .gitignore                 # Git ignore rules
├── JSON_DATABASE_GUIDE.md     # Detailed JSON DB guide
└── MIGRATION_SUMMARY.md       # Migration details
```

## 🔄 User Workflow

### 1. Authentication
```
Sign Up → Login → Session Created → Access Protected Features
```

### 2. Shopping
```
Browse Products → Add to Cart → Update Quantities → Checkout
```

### 3. Checkout
```
Enter Shipping Details → Select Payment → Place Order → Confirmation
```

### 4. Order Management
```
View Orders → Cancel (if Pending) → Reorder Previous Orders
```

## 🛍️ Pre-loaded Products

1. **Aloe Vera Gel** - ₹799.00
   - Pure and natural aloe vera gel for skin care

2. **Ashwagandha Tablets** - ₹1,899.00
   - Herbal tablets for immunity and wellness

3. **Neem Face Wash** - ₹999.00
   - Gentle face wash with neem for clear skin

4. **Amla Juice** - ₹1,199.00
   - Pure Amla juice for immunity boost

5. **Giloy Juice** - ₹1,299.00
   - Herbal juice for overall wellness

## 🔐 Security Features

- ✅ Password hashing with bcrypt
- ✅ Session-based authentication
- ✅ Input validation on all endpoints
- ✅ Protected data directory (.htaccess)
- ✅ No SQL injection vulnerabilities
- ✅ Secure file permissions

## 📱 Responsive Design

Optimized for all devices:
- 🖥️ Desktop (1024px+)
- 📱 Tablet (768px - 1024px)
- 📱 Mobile (< 768px)

## 🧪 Testing

### Create Test Account
1. Go to Sign Up page
2. Enter details:
   - Username: testuser
   - Email: test@example.com
   - Password: test123456
3. Login and start shopping!

### Test Features
- ✅ User registration
- ✅ User login/logout
- ✅ Browse products
- ✅ Add to cart
- ✅ Update cart quantities
- ✅ Remove cart items
- ✅ Place orders
- ✅ View order history
- ✅ Cancel orders
- ✅ Reorder functionality
- ✅ Buy now (quick purchase)

## 🐛 Troubleshooting

### Permission Errors
```bash
# Linux/Mac
chmod 755 data/
chmod 644 data/*.json

# Windows: Right-click data folder → Properties → Security
# Ensure IUSR has read/write permissions
```

### PHP Not Found
```bash
# Install PHP
# Ubuntu/Debian
sudo apt install php

# Mac (Homebrew)
brew install php

# Windows: Download from php.net
```

### Port Already in Use
```bash
# Use different port
php -S localhost:8080
```

### Session Issues
- Clear browser cookies
- Restart PHP server
- Check browser console (F12) for errors

### Cart Not Saving
- Ensure you're logged in
- Check data/cart.json is writable
- Verify session is active

## 📚 Documentation

- **[JSON_DATABASE_GUIDE.md](JSON_DATABASE_GUIDE.md)** - Complete JSON database documentation
- **[MIGRATION_SUMMARY.md](MIGRATION_SUMMARY.md)** - Migration details and improvements
- **[FIXES_SUMMARY.md](FIXES_SUMMARY.md)** - All fixes applied to the project

## 🎯 API Endpoints

All endpoints return JSON responses:

| Endpoint | Method | Auth Required | Description |
|----------|--------|---------------|-------------|
| `/actions/get_products.php` | GET | No | Get all products |
| `/actions/signup_action.php` | POST | No | Register new user |
| `/actions/login_action.php` | POST | No | User login |
| `/actions/check_session.php` | GET | No | Check login status |
| `/actions/logout.php` | GET | Yes | User logout |
| `/actions/add_to_cart.php` | POST | Yes | Add item to cart |
| `/actions/get_cart.php` | GET | Yes | Get cart items |
| `/actions/update_cart.php` | POST | Yes | Update cart quantity |
| `/actions/remove_cart_item.php` | POST | Yes | Remove cart item |
| `/actions/buy_now.php` | POST | Yes | Quick purchase |
| `/actions/place_order.php` | POST | Yes | Place order |
| `/actions/get_orders.php` | GET | Yes | Get user orders |
| `/actions/cancel_order.php` | POST | Yes | Cancel order |
| `/actions/reorder.php` | POST | Yes | Reorder from history |

## 💾 Backup & Recovery

### Backup
```bash
# Simple backup
cp -r data/ backup/

# With timestamp
cp -r data/ backup/data_$(date +%Y%m%d)/

# Compressed
tar -czf backup_$(date +%Y%m%d).tar.gz data/
```

### Restore
```bash
# From backup
cp -r backup/data_YYYYMMDD/* data/

# From archive
tar -xzf backup_YYYYMMDD.tar.gz
```

## 🚀 Deployment

### Development
```bash
php -S localhost:8000
```

### Production (Apache)
1. Copy files to web root
2. Ensure `.htaccess` is active
3. Set proper permissions
4. Configure virtual host

### Production (Nginx)
1. Copy files to web root
2. Configure PHP-FPM
3. Set proper permissions
4. Add security rules to nginx.conf

## 📈 Performance

### Current Capacity
- Products: Up to 500 efficiently
- Users: Up to 1,000 efficiently
- Orders: Up to 5,000 efficiently

### For Larger Scale
- Implement caching
- Add search indexing
- Consider database migration (PostgreSQL/MongoDB)
- Use CDN for images

## 🔧 Customization

### Add New Products
Edit `data/products.json`:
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

### Modify Styles
- Global: `assets/css/style.css`
- Page-specific: `assets/css/[page].css`
- Responsive: `assets/css/responsive.css`

## 🆘 Support

### Check Logs
```bash
# PHP errors
tail -f /var/log/apache2/error.log

# Or enable in PHP
# Edit php.ini: display_errors = On
```

### Common Issues

| Issue | Solution |
|-------|----------|
| Blank page | Check PHP errors, verify file permissions |
| Can't login | Verify user exists in users.json |
| Cart empty | Check session, ensure logged in |
| Images broken | Verify assets/images/ folder exists |
| Checkout fails | Must be logged in with items in cart |

## 📝 Notes

- All prices in Indian Rupees (₹)
- Orders cancellable only if status is 'Pending' or 'Processing'
- Cart clears after successful order
- Product stock tracked but not enforced
- Session timeout: 24 minutes (default PHP setting)

## 🎓 Learning Resources

This project demonstrates:
- PHP session management
- JSON file operations
- RESTful API design
- Frontend-backend integration
- Responsive web design
- E-commerce workflows

## 📄 License

This project is open source and available for educational purposes.

## 🙏 Acknowledgments

Built with:
- PHP for backend logic
- Vanilla JavaScript for interactivity
- CSS3 for styling
- JSON for data storage

---

**Ready to start?** Run `./setup.sh` (Linux/Mac) or `setup.bat` (Windows), then `php -S localhost:8000` and visit `http://localhost:8000`

For detailed documentation, see [JSON_DATABASE_GUIDE.md](JSON_DATABASE_GUIDE.md)
# web
# web
