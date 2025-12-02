# Property Bazzar Platform

A comprehensive real estate management system built with PHP and MySQL that enables users to buy, sell, and rent properties through a role-based interface.

## Features

- **Role-Based Access Control**: Admin, Agent, and Customer roles with specific permissions
- **Property Management**: Add, edit, delete, and browse property listings
- **Transaction System**: Secure property transactions with locking mechanism
- **Loan Applications**: Apply for home loans and loans against property
- **Valuation Reports**: Agents can generate and upload property valuations
- **Admin Verification**: Property verification workflow before public listing
- **Query System**: Communication between customers and platform

## Technology Stack

- **Backend**: PHP 7.4+
- **Database**: MySQL 8.0+
- **Frontend**: HTML5, Tailwind CSS, JavaScript
- **Server**: Apache 2.4+

## Installation

### Prerequisites

- PHP 7.4 or higher with MySQLi extension
- MySQL 8.0 or higher
- Apache 2.4 with mod_rewrite enabled
- Minimum 2GB RAM, 20GB storage

### Setup Steps

1. **Clone or extract the project files**

2. **Create MySQL database**
   ```bash
   mysql -u root -p
   CREATE DATABASE property_bazzar;
   exit;
   ```

3. **Import database schema**
   ```bash
   mysql -u root -p property_bazzar < database/schema.sql
   ```

4. **Configure database connection**
   
   Edit `config/config.php` or set environment variables:
   ```php
   DB_HOST=localhost
   DB_USER=root
   DB_PASS=your_password
   DB_NAME=property_bazzar
   ```

5. **Set directory permissions**
   ```bash
   chmod 755 assets/images/uploads
   chmod 755 assets/images/uploads/valuations
   chmod 755 logs
   ```

6. **Configure Apache**
   
   Ensure `.htaccess` is enabled and mod_rewrite is active:
   ```bash
   sudo a2enmod rewrite
   sudo systemctl restart apache2
   ```

7. **Access the application**
   
   Open your browser and navigate to: `http://localhost/property_bazzar`

## Default Admin Credentials

- **Email**: admin@propertybazzar.com
- **Password**: Admin@123

**Important**: Change the default admin password after first login.

## Project Structure

```
property_bazzar/
├── admin/              # Admin panel files
├── agent/              # Agent panel files
├── api/                # API endpoints
├── assets/             # Static assets (CSS, JS, images)
├── auth/               # Authentication files
├── config/             # Configuration files
├── customer/           # Customer panel files
├── database/           # Database schema
├── includes/           # Shared components and utilities
└── logs/               # Application logs
```

## Security Features

- Password hashing with bcrypt
- Prepared statements for SQL injection prevention
- CSRF token protection
- XSS prevention through output encoding
- Secure session management
- File upload validation
- Role-based access control

## Configuration

### Session Settings

Sessions are configured in `config/session.php` with:
- HttpOnly cookies
- Secure flag (enable in production with HTTPS)
- SameSite=Strict
- 30-minute timeout

### File Upload Limits

- Images: 5MB maximum
- PDFs: 10MB maximum
- Allowed types: JPG, JPEG, PNG, PDF

### Database Connection

Connection pooling is handled automatically. The connection is established on first use and reused throughout the request lifecycle.

## Development

### Error Logging

Errors are logged to `logs/app.log` and `logs/php_errors.log`. In production, ensure `display_errors` is set to `Off` in `config/config.php`.

### Adding New Features

1. Follow the existing directory structure
2. Use prepared statements for all database queries
3. Implement CSRF protection for state-changing operations
4. Validate and sanitize all user inputs
5. Use the utility functions in `includes/functions.php`

## Troubleshooting

### Database Connection Issues

- Verify MySQL is running
- Check database credentials in `config/config.php`
- Ensure the database exists and schema is imported

### File Upload Issues

- Check directory permissions (755 for directories)
- Verify PHP upload limits in php.ini
- Ensure upload directories exist

### Session Issues

- Check PHP session configuration
- Verify session directory is writable
- Clear browser cookies and try again

## License

Proprietary - All rights reserved

## Support

For support and questions, contact the development team.
