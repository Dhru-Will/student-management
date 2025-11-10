# 🎓 Student Management System (Laravel)

A simple yet powerful **CRUD-based web application** built using **Laravel**, **PHP**, and **SQLite**.  
This project allows you to **add, view, edit, and delete student records**, showcasing database handling and dynamic UI development skills.

---

## 🖼️ Screenshots

| Dashboard | Add Student | Edit Student |
|------------|--------------|--------------|
| ![Dashboard](assets/dashboard.png) | ![Add Student](assets/add_student.png) | ![Edit Student](assets/edit_student.png) |


---

## 🚀 Features

- 🧾 **CRUD Operations** – Add, edit, delete, and view student data  
- 🧱 **Laravel 10** framework for robust MVC structure  
- 🗄️ **SQLite / MySQL** database for persistence  
- 🎨 **Bootstrap 5** for a clean and responsive UI  
- 📋 **Pagination** using Eloquent ORM  
- 🧰 Easy to extend for courses, departments, or marks management  

---

## 🛠️ Tech Stack

| Layer | Technology |
|-------|-------------|
| Backend | Laravel 10, PHP 8.1 |
| Frontend | Bootstrap 5, Blade Templates |
| Database | SQLite (default) / MySQL |
| Tools | Composer, Artisan CLI, VS Code |

---

## ⚙️ Setup Instructions

```bash
# Clone the repo
git clone git@github.com:Dhru-Will/student-management.git
cd student-management

# Install dependencies
composer install
npm install

# Setup environment
cp .env.example .env
php artisan key:generate

# Use SQLite for simplicity
touch database/database.sqlite
php artisan migrate

# Run the app
php artisan serve
