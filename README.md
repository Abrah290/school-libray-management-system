# School Library Management System

A complete beginner-friendly PHP, MySQL, HTML, CSS and JavaScript library management system.

## Requirements

- Windows
- PHP 8.0 or newer with the PDO MySQL extension
- MySQL Server 8.0
- MySQL Workbench

## 1. Install PHP on Windows

1. Download the PHP 8 Thread Safe ZIP for Windows from https://windows.php.net/download/
2. Extract it to `C:\php`.
3. Open `C:\php\php.ini-development`, save a copy as `C:\php\php.ini`, and enable these lines by removing the leading semicolon:
   - `extension=pdo_mysql`
   - `extension=mysqli`
4. Add `C:\php` to the Windows `Path` environment variable.
5. Open a new PowerShell window and verify PHP:

```powershell
php --version
php -m
```

`pdo_mysql` should be listed.

## 2. Start MySQL

Start the MySQL 8 service using Services (`services.msc`) or:

```powershell
net start MySQL80
```

Open MySQL Workbench and connect to the local server.

## 3. Create the database

1. In MySQL Workbench, open `database.sql`.
2. Execute the complete script.
3. Confirm that `school_library_db` appears in the Schemas panel.

The script creates the database, tables, relationships, constraints and sample records.

## 4. Configure database credentials

Open `config/database.php`. Change the default password if the MySQL `root` account has one:

```php
$databasePassword = 'your_mysql_password';
```

Do not expose this password in HTML or JavaScript.

## 5. Run the project

Open the project folder in VS Code. From the project root, run:

```powershell
php -S localhost:8000
```

Do not use XAMPP, WAMP, Laragon or Apache. Open:

http://localhost:8000

## Testing checklist

1. Open Dashboard and confirm statistics use database values.
2. Register a book, then edit and search for it.
3. Try deleting a book that has no active borrowing record.
4. Register and edit a student.
5. Borrow an available book and confirm available copies decrease.
6. Try borrowing a book with zero available copies.
7. Return a borrowed book and confirm available copies increase.
8. Try returning a borrowing record twice.
9. Open Overdue Books to view books past their due date.
10. Open Reports and test Print Report.

## Project structure

- `dashboard.php` - database dashboard
- `books/` - book CRUD
- `students/` - student CRUD and history
- `borrow/` - borrowing records and transactions
- `returns/` - return transactions
- `overdue/` - overdue report
- `reports/` - printable reports
- `config/database.php` - PDO database connection
- `database.sql` - MySQL database and sample data
