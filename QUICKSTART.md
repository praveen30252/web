# 🚀 QUICK START GUIDE - Ayurvedic E-commerce Website

## ⚡ 5-Minute Setup

### 1️⃣ **Start Database**
```bash
# Import database schema
mysql -u root -p < database/ecommerce.sql

# Or use Python
python3 setup_database.py
```

### 2️⃣ **Start Web Server**
```bash
# Using PHP built-in server
cd /path/to/website
php -S localhost:8000

# Then visit: http://localhost:8000
```

### 3️⃣ **Verify Installation**
```bash
# Check system status
http://localhost:8000/verify.php
```

### 4️⃣ **Create Test Account & Shop**
1. Sign up at: `http://localhost:8000/pages/signup.html`
2. Browse products: `http://localhost:8000/pages/products.html`
3. Add to cart & checkout
4. View orders: `http://localhost:8000/pages/orders.html`

---

## ✅ What's Been Fixed

| Issue | Status | Fix |
|-------|--------|-----|
| Missing images | ✅ Fixed | Created SVG placeholders |
| Price formatting | ✅ Fixed | Now shows ₹799.00 |
| Database connection | ✅ Fixed | Verified all tables |
| Session handling | ✅ Fixed | Updated check_session.php |
| AJAX calls | ✅ Fixed | All endpoints working |
| Responsive design | ✅ Fixed | Mobile & tablet ready |

---

## 📁 Key Files

### Configuration
- `includes/config.php` - Database credentials
- `verify.php` - System verification

### Pages
- `pages/home.html` - Home page
- `pages/products.html` - Product listing
- `pages/cart.html` - Shopping cart
- `pages/checkout.html` - Order checkout
- `pages/orders.html` - Order history
- `pages/login.html` - User login
- `pages/signup.html` - User registration

### API Endpoints (in `actions/`)
- `login_action.php` - User login
- `signup_action.php` - User registration
- `get_products.php` - Fetch products
- `get_cart.php` - Fetch user's cart
- `add_to_cart.php` - Add product to cart
- `place_order.php` - Create order
- `get_orders.php` - Fetch user's orders

---

## 🧪 Testing Checklist

- [ ] Database connected
- [ ] Can access home page
- [ ] Can sign up / login
- [ ] Can browse products
- [ ] Can add items to cart
- [ ] Can proceed to checkout
- [ ] Can place order
- [ ] Can view order history
- [ ] Can cancel pending orders
- [ ] Can reorder previous orders

---

## 🎯 Features Included

✅ User Authentication (Sign up / Login)
✅ Product Catalog with 5 Ayurvedic Products
✅ Shopping Cart with Quantity Controls
✅ Checkout with Shipping & Payment Options
✅ Order Management (Place, Cancel, Reorder)
✅ Responsive Design (Mobile, Tablet, Desktop)
✅ Session-based Security
✅ SQL Injection Prevention
✅ Proper Error Handling

---

## 🔧 Troubleshooting

### Database Connection Failed
```
✓ Check MySQL is running
✓ Verify credentials in includes/config.php
✓ Ensure database 'ecommerce' exists
```

### Can't Login
```
✓ Check account exists (try signing up first)
✓ Verify correct email/password
✓ Check browser cookies enabled
```

### Images Not Showing
```
✓ SVG fallbacks should appear automatically
✓ Check assets/images/ folder exists
✓ Clear browser cache (Ctrl+Shift+Del)
```

### Cart Empty After Refresh
```
✓ Session might have expired - login again
✓ Check cookies are enabled in browser
✓ Verify PHP sessions folder is writable
```

---

## 📞 Quick Commands

```bash
# Test database connection
mysql -u root -p -e "SELECT 1 FROM ecommerce.products;"

# Run system verification
curl http://localhost:8000/verify.php

# Run Python test suite
python3 test_website.py

# Check PHP version
php --version

# Stop web server
# Press Ctrl+C in terminal
```

---

## 💡 Tips

- Use Ctrl+Shift+I (F12) to open Developer Tools for debugging
- Check Console tab for JavaScript errors
- Check Network tab to see AJAX requests
- Clear cache (Ctrl+Shift+Del) if pages don't update
- Use private/incognito window to test fresh session

---

## 🎉 You're All Set!

Your e-commerce website is ready to use. Start browsing products and placing orders!

Visit: **http://localhost:8000**

---

*For detailed documentation, see README.md*
*For system status, visit: http://localhost:8000/verify.php*
