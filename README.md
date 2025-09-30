# Task Manager

A full-featured, secure, and responsive task management web application built with PHP (OOP), MySQL, and JavaScript (with responsive Tailwind CSS UI).

## Features

- User registration, login, and logout
- Add, edit, delete, and complete/incomplete tasks
- Each user’s tasks are private and secure
- Live stats for total, pending, and completed tasks
- Fully responsive dark/light mode UI

## Setup Instructions

### 1. Download/Clone the Project

- **GitHub:** Clone the repository:
  ```bash
  git clone https://github.com/your_username/Task_Manager.git
  ```
- **ZIP:** Download and extract the .zip file provided.

### 2. Create a MySQL Database

- Open your MySQL client (phpMyAdmin, MySQL command line, etc.)
- Run:
  ```sql
  CREATE DATABASE your_database_name CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
  ```

### 3. Import the Required Tables

Run the following SQL inside your new database (replace table/field names if you changed them):

```sql
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE tasks (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  title VARCHAR(255) NOT NULL,
  description TEXT,
  status ENUM('pending','completed') DEFAULT 'pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
```

### 4. Set Up Database Connection

- In `config/database.php`, set your database credentials:
  ```php
  private $db_name = 'your_database_name';
  private $username = 'your_db_user';
  private $password = 'your_db_password';
  ```

### 5. Deploy to Local Server

- Place your project folder in your XAMPP/LAMP/MAMP/other web server’s root directory (`htdocs` or `www`).
- Start Apache and MySQL.
- Visit: `http://localhost/Task_Manager/index.php`

### 6. Usage

- Register a new user
- Log in and start adding, editing, marking, or deleting tasks
- Use the theme toggle button for light/dark mode

## Project Structure

```
Task_Manager/
├── assets/
│   └── js/
│       └── main.js
├── auth/
│   ├── login.php
│   ├── logout.php
│   └── signup.php
├── config/
│   └── database.php
├── includes/
│   ├── functions.php
│   └── session.php
├── tasks/
│   ├── create.php
│   ├── delete.php
│   ├── fetch.php
│   ├── toggle.php
│   └── update.php
├── index.php
├── dashboard.php
└── README.md
```

## Requirements

- PHP 7.4+
- MySQL 5.7+/MariaDB
- Apache/Nginx Web Server
- Node.js (optional, only if you want to use npm for Tailwind)

## Security Notes

- Passwords are securely hashed using PHP’s password_hash.
- All input is validated and sanitized.
- Uses prepared statements to prevent SQL injection.

