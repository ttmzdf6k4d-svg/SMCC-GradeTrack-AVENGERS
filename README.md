
# SMCC GradeTrack

**A Web-Based Senior High School Grade Tracking and Submission Management System for Saint Michael College of Caraga (SMCC).**

## 1. Project Overview

SMCC GradeTrack is a web-based system designed to help Senior High School administrators, advisers, and subject teachers manage, monitor, and track students' academic grades and grade submissions.

The system focuses exclusively on grading and grade submission management. It is not an enrollment or full school management system.

## 2. Main Objectives

- Centralize Senior High School grade records.
- Allow subject teachers to encode and submit student grades.
- Allow advisers to monitor the academic performance of their assigned sections.
- Allow administrators to review and monitor grade submissions.
- Track grade submission status and history.
- Support the different academic calendars of Grade 11 and Grade 12.

## 3. Academic Structure

The system supports two academic structures:

| Grade Level | Academic Periods |
|---|---|
| Grade 11 | Three Trimesters |
| Grade 12 | Two Semesters |

## 4. User Roles

| Role | Responsibilities |
|---|---|
| Admin / Principal | Manage user accounts and oversee grade submissions. |
| Adviser | Monitor the academic performance of assigned advisory sections. |
| Subject Teacher | Encode and submit grades for assigned subjects and sections. |

## 5. Technologies Used

- **Backend:** PHP 8.3, Laravel 12
- **Frontend:** HTML5, CSS3, JavaScript, Bootstrap 5, Blade
- **Database:** MySQL
- **Development Environment:** XAMPP
- **Version Control:** Git and GitHub
- **Code Editor:** Visual Studio Code

## 6. Current Project Structure

```text
smcc-gradetrack/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   └── Middleware/
│   └── Models/
├── database/
│   ├── migrations/
│   └── seeders/
├── public/
│   └── images/
├── resources/
│   └── views/
│       ├── auth/
│       ├── layouts/
│       ├── school-years/
│       └── users/
├── routes/
│   └── web.php
├── .env.example
├── .gitignore
├── artisan
├── composer.json
└── README.md
```

## 7. Implemented Features

- User authentication and logout.
- Role-based access control.
- User account management.
- Academic year management.
- Dashboard interface.

Additional grading and academic period management features are part of the ongoing development.

## 8. Installation and Setup

### Prerequisites

Install the following before running the project:

- PHP 8.3 or later
- Composer
- MySQL
- XAMPP
- Git
- Node.js and npm (if frontend assets need to be built)

### Step 1: Clone the Repository

```bash
git clone https://github.com/ttmzdf6k4d-svg/SMCC-GradeTrack-AVENGERS.git
```

### Step 2: Open the Project Folder

```bash
cd SMCC-GradeTrack-AVENGERS
```

### Step 3: Install Dependencies

```bash
composer install
```

### Step 4: Create the Environment File

For Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

### Step 5: Generate the Application Key

```bash
php artisan key:generate
```

### Step 6: Configure the Database

Create a MySQL database named:

```text
smcc_gradetrack
```

Update the database settings in your `.env` file:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=smcc_gradetrack
DB_USERNAME=root
DB_PASSWORD=
```

### Step 7: Run Database Migrations

```bash
php artisan migrate
```

### Step 8: Start the Development Server

```bash
php artisan serve
```

Open the application in your browser:

```text
http://127.0.0.1:8000
```

## 9. Development Guidelines

All team members must follow the project's coding standards and collaboration guidelines.

Please read:

- [STYLE_GUIDE.md](STYLE_GUIDE.md) – Coding standards and formatting.
- [CONTRIBUTING.md](CONTRIBUTING.md) – Branching, commits, and pull request procedures.
- [PEER_REVIEW_CHECKLIST.md](PEER_REVIEW_CHECKLIST.md) – Code review requirements.


## 10. Development Team

**Project:** SMCC GradeTrack

**Institution:** Saint Michael College of Caraga

**Program:** Senior High School

**Team Members:**

1. Aldouz Rad M. Ramilo
2. Princess Ann Cahilig
3. Princess Vasquez
4. Sabiena Alvar

**Instructor:** Elbert Moyon

## 11. Project Status

SMCC GradeTrack is currently under development. Features and documentation will be updated as the project progresses.
