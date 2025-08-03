# PayPal Clone - Complete Payment Platform

A fully functional PayPal clone built with PHP, MySQL, and modern CSS. This project includes user authentication, wallet management, money transfers, and transaction history tracking.

## 🚀 Features

### ✅ Core Features
- **User Authentication**: Secure signup/login with password encryption
- **Dashboard**: User-friendly dashboard with balance and quick actions
- **Wallet System**: Add funds to your wallet with quick amount buttons
- **Send Money**: Transfer money to other users using email addresses
- **Transaction History**: Complete transaction tracking with filtering
- **Responsive Design**: Works perfectly on desktop and mobile devices

### ✅ Security Features
- Password hashing using PHP's `password_hash()`
- SQL injection prevention with prepared statements
- Session-based authentication
- Input validation and sanitization
- Transaction rollback on errors

### ✅ User Experience
- Modern PayPal-inspired design
- Smooth animations and hover effects
- Intuitive navigation
- Real-time balance updates
- Quick amount selection buttons
- Transaction filtering (All/Sent/Received)

## 📁 Project Structure

```
paypalclone/
├── css/
│   └── style.css              # Main stylesheet
├── includes/
│   ├── db.php                 # Database connection
│   └── auth.php               # Authentication functions
├── index.php                  # Homepage
├── login.php                  # User login
├── signup.php                 # User registration
├── logout.php                 # Logout functionality
├── dashboard.php              # Main dashboard
├── wallet.php                 # Add funds to wallet
├── send_money.php             # Send money to others
├── transactions.php           # Transaction history
├── database_setup.sql         # Database schema
└── README.md                  # This file
```

## 🛠️ Installation & Setup

### Prerequisites
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Web server (Apache/Nginx) or XAMPP/WAMP

### Step 1: Database Setup
1. Open your MySQL client (phpMyAdmin, MySQL Workbench, or command line)
2. Run the SQL commands from `database_setup.sql`
3. This will create the database and tables automatically

### Step 2: Configure Database Connection
1. Open `includes/db.php`
2. Update the database credentials:
   ```php
   $host = "localhost";
   $username = "your_username";
   $password = "your_password";
   $database = "paypalclone";
   ```

### Step 3: Upload Files
1. Upload all files to your web server
2. Ensure the `includes/` folder is accessible
3. Make sure file permissions are set correctly

### Step 4: Test the Application
1. Open your browser and navigate to the project URL
2. Create a new account or use test accounts:
   - Email: `john@example.com`, Password: `password`
   - Email: `jane@example.com`, Password: `password`
   - Email: `bob@example.com`, Password: `password`

## 🎯 How to Use

### For New Users
1. **Sign Up**: Create a new account with your name, email, and password
2. **Add Funds**: Go to Wallet page and add money to your account
3. **Send Money**: Use the Send Money page to transfer funds to other users
4. **Track Transactions**: View your transaction history with detailed information

### For Existing Users
1. **Log In**: Use your email and password to access your account
2. **Dashboard**: View your current balance and recent transactions
3. **Manage Funds**: Add more money or send payments to friends
4. **Transaction History**: Filter and view all your past transactions

## 🔧 Customization

### Styling
- Edit `css/style.css` to customize colors, fonts, and layout
- The design uses CSS Grid and Flexbox for responsive layouts
- PayPal blue color scheme: `#003087`

### Functionality
- Modify `includes/auth.php` to add new authentication features
- Update database schema in `database_setup.sql` for additional fields
- Add new pages by following the existing file structure

### Security Enhancements
- Enable HTTPS for production use
- Add rate limiting for login attempts
- Implement two-factor authentication
- Add email verification for new accounts

## 🚀 Deployment

### Local Development
- Use XAMPP, WAMP, or MAMP for local development
- Place files in `htdocs/` or `www/` directory
- Access via `http://localhost/paypalclone/`

### Production Deployment
1. Upload files to your web server
2. Configure database connection for production
3. Enable HTTPS/SSL
4. Set proper file permissions
5. Configure error logging

## 📱 Mobile Responsiveness

The application is fully responsive and works on:
- Desktop computers
- Tablets
- Mobile phones
- All modern browsers

## 🔒 Security Considerations

- Passwords are hashed using PHP's `password_hash()`
- SQL injection is prevented with prepared statements
- Input is validated and sanitized
- Sessions are used for authentication
- Database transactions ensure data integrity

## 🐛 Troubleshooting

### Common Issues

**Database Connection Error**
- Check database credentials in `includes/db.php`
- Ensure MySQL service is running
- Verify database exists

**Page Not Found**
- Check file permissions
- Ensure .htaccess is configured (if using Apache)
- Verify file paths are correct

**Login Issues**
- Clear browser cookies and cache
- Check if sessions are enabled in PHP
- Verify database tables exist

## 📞 Support

If you encounter any issues:
1. Check the error logs
2. Verify all files are uploaded correctly
3. Ensure database is properly configured
4. Test with the provided sample accounts

## 📄 License

This project is for educational purposes. Feel free to modify and use for learning.

## 🎉 Features Completed

✅ Homepage with PayPal-inspired design  
✅ User registration and login system  
✅ Secure password hashing  
✅ User dashboard with balance display  
✅ Wallet system for adding funds  
✅ Send money functionality  
✅ Transaction history with filtering  
✅ Responsive design for all devices  
✅ Modern UI with animations  
✅ Database transaction safety  
✅ Input validation and error handling  

---

**Enjoy your PayPal Clone! 🚀** 