# 🎓 Student Record System (Glassmorphism UI)

A modern, responsive CRUD (Create, Read, Update, Delete) web application built with pure PHP and MySQL. This project demonstrates secure database management combined with a premium, responsive Glassmorphism user interface.

## ✨ Features

* **Full CRUD Functionality:** Easily add, view, update, and delete student records.
* **Secure Authentication:** Protected admin dashboard using PHP Sessions.
* **SQL Injection Prevention:** 100% secure database queries utilizing PHP PDO Prepared Statements.
* **Modern Glassmorphism UI:** Frosted glass panels, smooth gradient backgrounds, and refined typography.
* **Responsive Design:** Fully optimized for both desktop and mobile viewing with flexbox layouts.
* **Smooth UX:** Features animated modal confirmations for deletions, interactive hover states, and a toggleable password reveal.

## 🛠️ Tech Stack

* **Backend:** PHP 8+ (Pure/Vanilla)
* **Database:** MySQL (via PDO)
* **Frontend:** HTML5, CSS3, Vanilla JavaScript
* **Styling:** Custom CSS (Glassmorphism, Flexbox, CSS Keyframe Animations)

## 🚀 Quick Start Guide

### Prerequisites
* A local server environment (XAMPP, MAMP, Laragon, etc.)
* PHP and MySQL running.

### Installation
1.  Clone this repository to your local server's root directory (e.g., `htdocs` or `www`):
    ```bash
    git clone 
    [https://github.com/NesteaApple/WEB-DEV-student-record-system-php.git]
    (https://github.com/NesteaApple/WEB-DEV-student-record-system-php.git)
    ```
2.  Open your MySQL manager (like phpMyAdmin) and run the following SQL command to create the database and table:
    ```sql
    CREATE DATABASE IF NOT EXISTS school_db;
    USE school_db;

    CREATE TABLE IF NOT EXISTS students (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        email VARCHAR(100) NOT NULL,
        course VARCHAR(100) NOT NULL
    );
    ```
3.  Open `index.php` and verify the database configuration matches your local setup:
    ```php
    $db_host = 'localhost';
    $db_name = 'school_db';
    $db_user = 'root'; 
    $db_pass = '';     
    ```
4.  Open the project in your browser (e.g., `http://localhost/student-record-system-php`).
5.  Log in using the default credentials:
    * **Username:** `admin`
    * **Password:** `password123`

## 📸 Screenshots
*(Pro-tip: Once you push to GitHub, take a screenshot of your login screen and dashboard, drop them in the repository, and replace this line with the images! Example: `![Dashboard](screenshot.png)`)*

## 👨‍💻 Author

**Henre Aidenry E. Saludo**
*BSIT Student | Web Developer & Designer*v