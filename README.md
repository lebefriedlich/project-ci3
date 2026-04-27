# 🚀 Task Management System (CI 3.1.13)

A professional, full-featured Task Management application built with **CodeIgniter 3**, **Bootstrap 5**, and **jQuery**. Designed for efficiency and security.

## ✨ Key Features

- 🔐 **Secure Authentication**: Custom session-based login system with `PASSWORD_BCRYPT` hashing.
- 🛡️ **CSRF Protection**: Integrated security tokens for all forms and AJAX requests.
- 👥 **Multi-Role System**: 
  - **Admin**: Manage all users and oversee all tasks.
  - **User**: Manage personal tasks and update own profile.
- ✅ **Task Management**: CRUD operations for tasks with titles, descriptions, deadlines, and status tracking.
- 🔍 **Dynamic Filtering**: AJAX-powered search and status filtering for a smooth user experience.
- 📊 **Statistics Dashboard**: Real-time summary of total, pending, and completed tasks.
- 👤 **Profile Management**: Users can update their name, email, and password.
- 🛠️ **Clean Architecture**: Built using `MY_Controller` for centralized logic and a clean template system.

## 🛠️ Tech Stack

- **Backend**: CodeIgniter 3.1.13 (PHP 7.4 - 8.2+)
- **Frontend**: Bootstrap 5, jQuery 3.7, SweetAlert2, Bootstrap Icons
- **Database**: MySQL / MariaDB

## 🚀 Getting Started

### Prerequisites
- PHP >= 7.4
- MySQL / MariaDB
- Web Server (Apache/Nginx) or PHP CLI

### Installation Steps

1. **Clone the Repository**
   ```bash
   git clone https://github.com/yourusername/task-manager-ci3.git
   cd task-manager-ci3
   ```

2. **Environment Setup**
   - Copy `.env.example` to `.env`:
     ```bash
     cp .env.example .env
     ```
   - Open `.env` and configure your database and base URL:
     ```env
     DB_HOSTNAME=localhost
     DB_USERNAME=root
     DB_PASSWORD=
     DB_DATABASE=project_ci3
     BASE_URL=http://localhost:8080/
     ```

3. **Database Setup**
   - Create a new database matching your `.env` settings.
   - Import the provided `database.sql` file into your database.

4. **Run the Application**
   - **Using PHP Built-in Server (Recommended for Dev)**:
     ```bash
     php -S localhost:8080 router.php
     ```
   - **Using Apache/XAMPP**: Move the project folder to `htdocs` and access it via `http://localhost/project-folder`.

## 🔑 Default Credentials

| Role | Email | Password |
|------|-------|----------|
| **Admin** | `admin@task.com` | `admin123` |

## 📝 Project Structure
- `application/core/MY_Controller.php`: Main controller for Auth and Layout rendering.
- `application/models/`: Contains `User_model` and `Task_model`.
- `application/views/layout/`: Global layout components (Header, Sidebar, Footer).
- `router.php`: Custom router for PHP built-in server to support clean URLs.

---
Developed with ❤️ using CodeIgniter 3.
