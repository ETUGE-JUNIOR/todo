# Todo App - Database Setup Guide

## SQL Database Schema

The application uses a MySQL database named `todo` with a `tasks` table.

### Database Details

- **Database Name:** `todo`
- **Table Name:** `tasks`
- **Columns:**
  - `id` - Primary key (auto-increment)
  - `title` - Task title (VARCHAR 255)
  - `status` - 0 for incomplete, 1 for complete
  - `created_at` - Auto timestamp on creation
  - `updated_at` - Auto timestamp on update

## How to Set Up

### Option 1: Using phpMyAdmin (Easiest)

1. Open your browser and go to: `http://localhost/phpmyadmin`
2. Click on the **SQL** tab in the top menu
3. Open the `database.sql` file from your editor and copy all the SQL code
4. Paste it into the SQL editor in phpMyAdmin
5. Click the **Go** button to execute

### Option 2: Using MySQL Command Line

1. Open Command Prompt or PowerShell
2. Navigate to your XAMPP folder:
   ```
   cd C:\xampp\mysql\bin
   ```
3. Connect to MySQL:
   ```
   mysql -u root -p
   ```
   (Press Enter when asked for password - default is empty for XAMPP)

4. Run the SQL file:
   ```
   source C:\xampp\htdocs\todo\database.sql;
   ```
   or manually paste the SQL commands

### Option 3: Using MySQL Workbench

1. Open MySQL Workbench
2. Connect to your local MySQL server
3. File → Open SQL Script → Select `database.sql`
4. Execute the script (Ctrl+Shift+Enter)

## Verify Installation

After running the SQL, verify the database was created:

```sql
-- Check if database exists
SHOW DATABASES;

-- Check if tasks table exists
USE todo;
SHOW TABLES;

-- Check table structure
DESCRIBE tasks;

-- Check if sample data was inserted
SELECT * FROM tasks;
```

## Database File Location

The `database.sql` file is located at: `C:\xampp\htdocs\todo\database.sql`

## Notes

- The default XAMPP user is `root` with no password
- The app uses MySQLi prepared statements for security
- All user input is properly sanitized and parameterized
- The `status` field uses integers (0/1) instead of boolean for compatibility
- Indexes are created on `status` and `created_at` for query optimization

## Troubleshooting

**"Access Denied" error:**
- Make sure XAMPP MySQL service is running
- Check your username and password in `db.php`

**"Database doesn't exist" error:**
- Run the SQL setup script again
- Check the database name is `todo`

**Tasks not showing:**
- Verify the `tasks` table has data: `SELECT * FROM tasks;`
- Check that `db.php` has correct database credentials
