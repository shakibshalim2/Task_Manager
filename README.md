Task Manager
A responsive web application built with PHP (OOP), MySQL, and Tailwind CSS for personal task management. Users can register, login, and manage their daily tasks with an elegant dashboard featuring task statistics and light/dark mode.

Features
User registration, login, and authentication

Create, update, delete, and mark tasks as complete

Personalized task lists per user

Dashboard showing counts for total, pending, and completed tasks

Responsive UI with light/dark theme toggle

Requirements
PHP >= 7.4

MySQL/MariaDB

Apache or Nginx web server

Composer (optional, if dependencies are used)

Node.js (optional, for Tailwind CSS if building from source)

Installation & Setup
Clone the repository or download the ZIP file.

Create a MySQL database and import the tables:

sql
CREATE DATABASE task_manager CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Run the provided schema SQL (users, tasks tables)
Configure database credentials in config/database.php

Place the project inside your web server root (e.g., htdocs or www)

Start your web server and MySQL service

Visit the project URL (e.g., http://localhost/Task_Manager/)

Register a new user and start managing your tasks

Usage
Add tasks via the dashboard form

Update or delete tasks as needed

Use the filters to view all, pending, or completed tasks

Toggle light/dark mode using the top right icon