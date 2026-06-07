# LoanTrack – Weekly Loan Collection System

A web-based loan collection management system designed to track weekly payments from borrowers, providing administrators full visibility over outstanding balances, payment histories, and collection schedules — built with a focus on clean OOP architecture in PHP.

---

## 📌 Overview

LoanTrack is a structured loan monitoring platform that helps administrators efficiently manage borrower records and weekly collection cycles. The system is designed not only as a functional tool but also as a personal exercise in applying Object-Oriented Programming principles and clean code structure in PHP.

---

## ✨ Features

### 🛡️ Admin Panel

- **Dashboard** — Overview of total borrowers, active loans, collected payments, and outstanding balances
- **Borrower Management** — Add, view, edit, and remove borrower records
- **Loan Management** — Create and manage loan entries per borrower
- **Weekly Collection Tracking** — Record and monitor weekly payments for each active loan
- **Payment History** — Full log of all payments made per borrower
- **Balance Monitoring** — Real-time tracking of remaining balances per loan
- **Collection Schedule** — View upcoming and overdue weekly collections

---

## 🏗️ Design Principles

This project was built with the following development goals in mind:

- **Object-Oriented Programming (OOP)** — PHP classes and methods are used throughout for clean separation of logic
- **Clean Code Structure** — Organized file and folder architecture for maintainability and readability
- **Separation of Concerns** — Controllers, models, and views are structured independently

---

## 🛠️ Tech Stack

| Layer    | Technology                         |
| -------- | ---------------------------------- |
| Frontend | HTML5, CSS3, Bootstrap, JavaScript |
| Backend  | PHP (OOP)                          |
| Database | MySQL                              |

---

## 🚀 Getting Started

### Prerequisites

- XAMPP or any local PHP server (Apache + MySQL)
- PHP 7.4 or higher
- MySQL 5.7 or higher

### Installation

1. **Clone the repository**

```bash
git clone https://github.com/adrianfernando2626-bot/LoanTrack-System.git
```

2. **Move to your server directory**

```bash
# For XAMPP
cp -r LoanTrack-System C:/xampp/htdocs/
```

3. **Set up the database**
   - Open `phpMyAdmin` at `http://localhost/phpmyadmin`
   - Create a new database called `loantrack`
   - Import the provided SQL file from the `database/` folder

4. **Configure database connection**
   - Open `includes/database.php`
   - Update your credentials:

   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   define('DB_NAME', 'loantrack');
   ```

5. **Run the application**
   - Start Apache and MySQL in XAMPP
   - Visit `http://localhost/LoanTrack-System`

---

## 📅 Timeline

**2025**

---

## 📄 License

This project is for educational purposes only.

---

## 📬 Contact

**Adrian Fernando**

- Email: adrianfernando2626@gmail.com
- GitHub: [@adrianfernando2626-bot](https://github.com/adrianfernando2626-bot)
