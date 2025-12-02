# Customer Module

This module contains all customer-facing functionality for the Property Bazzar Platform.

## Features Implemented

### Property Browsing
- `browse_properties.php` - Browse and search available properties
- `property_details.php` - View detailed property information

### Transactions
- `my_transactions.php` - View transaction history
- `confirm_transaction.php` - Confirm property purchases

### Loan Applications
- `apply_loan.php` - Apply for home loans or loans against property
- `my_loans.php` - View loan application history and status

### Query/Communication System
- `contact.php` - Submit queries and contact support
- `my_queries.php` - View query history and responses

### Dashboard
- `dashboard.php` - Customer dashboard overview

## Query System Features

### Customer Features
1. **Submit Query** (`contact.php`)
   - Form with message textarea (max 1000 characters)
   - Character counter
   - Client-side validation
   - CSRF protection

2. **View Query History** (`my_queries.php`)
   - List all submitted queries
   - Status badges (Open/Answered)
   - View responses from admin
   - Timestamps for submission and response

### Admin Features (in admin module)
1. **Manage Queries** (`admin/manage_queries.php`)
   - View all queries with filters (Open/Answered/All)
   - Customer information display
   - Respond to open queries via modal
   - Track response timestamps

## API Endpoints

- `api/submit_query.php` - Handle query submission
- `api/respond_query.php` - Handle admin responses to queries

## Security Features

- Role-based access control (customer/admin)
- CSRF token validation on all forms
- Input sanitization and validation
- Prepared SQL statements
- Session management
- Activity logging

## Database Schema

The query system uses the `queries` table:
```sql
CREATE TABLE queries (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    message TEXT NOT NULL,
    response TEXT,
    status ENUM('open', 'answered') DEFAULT 'open',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    answered_at TIMESTAMP NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user (user_id),
    INDEX idx_status (status)
);
```

## Usage

### For Customers
1. Navigate to "Submit Query" from the dashboard
2. Enter your message (max 1000 characters)
3. Submit the form
4. View your queries and responses in "My Queries"

### For Admins
1. Navigate to "Manage Queries" from admin dashboard
2. View open queries that need responses
3. Click "Respond" button on any open query
4. Enter response in the modal
5. Submit to mark query as answered
6. Customer can view the response in their query history
