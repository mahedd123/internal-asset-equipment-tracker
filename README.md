# Internal Asset & Equipment Tracker

An Internal Asset & Equipment Management System developed using Laravel. This web application helps an organization manage company assets, employee information, asset assignments, returns, and maintenance records.

## Project Overview

The system provides separate access for administrators and employees through role-based authentication.

Administrators can manage company assets and employees, assign equipment, process asset returns, and track maintenance records. Employees can log in to view their currently assigned assets.

## Technologies Used

- **Backend:** Laravel 13
- **Programming Language:** PHP
- **Database:** MySQL
- **Frontend:** HTML, Tailwind CSS
- **Development Environment:** Visual Studio Code
- **Version Control:** Git

## Main Features

### 1. Authentication & Authorization
- Admin and employee login.
- Session-based authentication.
- Role-based access control.
- Secure logout functionality.
- Restricted administrator routes.

### 2. Asset Management
- Add new company assets.
- View asset details.
- Update asset information.
- Delete assets.
- Manage asset categories and locations.
- Track asset availability and status.

### 3. Employee Management
- Add employee records.
- View employee information.
- Update employee details.
- Delete employee records.
- Manage employee departments and employment status.

### 4. Asset Assignment & Return
- Assign available assets to employees.
- Record assignment dates and conditions.
- View assignment records.
- Process asset returns.
- Update asset availability after returns.

### 5. Maintenance Management
- Create maintenance records.
- Record maintenance descriptions and reported dates.
- Track maintenance statuses.
- Update maintenance records as completed.

### 6. Employee Dashboard
- Employee-specific dashboard.
- View currently assigned assets.
- View asset tags, names, categories, locations, and assigned dates.

### 7. Admin Dashboard
- Centralized management dashboard.
- Navigation to all management modules.
- Quick access to assets, employees, assignments, and maintenance.

## Database Structure

The application uses MySQL with the following main tables:

| Table | Purpose |
|---|---|
| users | Authentication and user roles |
| departments | Department information |
| employees | Employee details |
| categories | Asset categories |
| locations | Asset locations |
| assets | Company asset records |
| asset_assignments | Asset assignment and return records |
| maintenance_records | Maintenance information |

## Installation & Setup

### Prerequisites
- PHP
- Composer
- MySQL
- Node.js (if frontend asset compilation is required)

### Step 1: Clone the Repository

```bash
git clone YOUR_GITHUB_REPOSITORY_URL
cd asset-tracker-app
```

### Step 2: Install Dependencies

```bash
composer install
```

### Step 3: Configure Environment

```bash
cp .env.example .env
php artisan key:generate
```

Update the database settings in the `.env` file:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=asset_tracker_db
DB_USERNAME=root
DB_PASSWORD=
```

Create the `asset_tracker_db` database in MySQL before running migrations.

### Step 4: Run Migrations

```bash
php artisan migrate
```

### Step 5: Seed Initial Data

```bash
php artisan db:seed --class=AdminUserSeeder
php artisan db:seed --class=DepartmentSeeder
```

### Step 6: Start the Application

```bash
php artisan serve
```

Open the application:

http://127.0.0.1:8000

## User Roles

**Administrator**
- Manage assets.
- Manage employees.
- Assign and return assets.
- Manage maintenance records.
- Access the administrator dashboard.

**Employee**
- Access the employee dashboard.
- View currently assigned assets.
- Cannot access administrator-only modules.

## Security Notes

- Passwords are stored using Laravel's password hashing.
- CSRF protection is used for form submissions.
- Administrator routes are protected using middleware.
- User roles are checked before granting access to restricted modules.
- Replace development credentials before deploying the application.

## Project Purpose

This project was developed to demonstrate the practical application of web development, database management, authentication, authorization, and CRUD operations in an organizational asset management environment.

---

**Project:** Internal Asset & Equipment Tracker  
**Framework:** Laravel  
**Database:** MySQL