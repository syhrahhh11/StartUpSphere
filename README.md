# 🚀 StartUpSphere
### A Web-Based Startup Mentoring Platform

## 📌 Project Overview

StartUpSphere is a web-based startup mentoring platform developed using CodeIgniter 4 and MySQL. The platform aims to connect startup founders with experienced mentors through a centralized system for startup management, mentorship applications, consultation bookings, payment tracking, and feedback management.

The system provides different dashboards and functionalities based on three user roles: Admin, Founder, and Mentor.

## ✨ Key Features

### 1. User Authentication
- User registration and login
- Role-based authentication
- Separate dashboards for different user roles

### 2. Admin Dashboard
- Manage and monitor registered users
- View startup statistics
- Monitor startup applications and approval status
- Track mentor requests and feedback
- Monitor platform revenue and transactions

### 3. Founder Dashboard
- Manage startup information
- Submit startup applications
- Browse available mentors
- Submit mentorship requests
- Manage consultations and payments
- Provide feedback

### 4. Mentor Dashboard
- Manage mentor profiles
- Set consultation pricing
- Create consultation packages
- Accept or reject mentorship requests
- Manage consultation schedules
- Provide meeting details

### 5. Mentor Marketplace
- Browse available mentors
- View mentor profiles and expertise
- Explore consultation services
- Request mentorship

### 6. Consultation and Payment Management
- Manage consultation bookings
- Schedule consultation meetings
- Track payment transactions
- Calculate platform fees and mentor income

## 👥 User Roles

| Role | Responsibilities |
|---|---|
| Admin | Manage users, startups, requests, and platform activities |
| Founder | Manage startups and request mentorship |
| Mentor | Manage mentor services and consultations |

## 🛠️ Technology Stack

| Category | Technology |
|---|---|
| Backend | PHP |
| Framework | CodeIgniter 4 |
| Frontend | HTML, CSS, JavaScript, Bootstrap |
| Database | MySQL |
| Local Server | XAMPP |
| Database Management | phpMyAdmin |
| Version Control | Git and GitHub |
| Code Editor | Visual Studio Code |

## ⚙️ Installation and Setup

### Prerequisites
- PHP 8.2 or higher
- Composer
- MySQL
- XAMPP
- Git

### Installation Steps

**1. Clone the repository**

```bash
git clone https://github.com/YOUR-USERNAME/StartUpSphere.git
```

**2. Navigate to the project directory**

```bash
cd StartUpSphere
```

**3. Install dependencies**

```bash
composer install
```

**4. Configure environment**

Copy the `env` file and rename the copy to `.env`.

Configure the database settings in `.env`:

```ini
database.default.hostname = localhost
database.default.database = startupsphere
database.default.username = root
database.default.password =
database.default.DBDriver = MySQLi
database.default.port = 3306
```

Adjust the database credentials according to your local environment.

**5. Create the database**

Create a MySQL database named:

```text
startupsphere
```

Import or execute the database SQL structure required by the application.

**6. Start XAMPP**

Start Apache and MySQL through the XAMPP Control Panel.

**7. Run the application**

```bash
php spark serve
```

**8. Open the application**

```text
http://localhost:8080
```

## 📸 Application Screenshots

Screenshots of the StartUpSphere application will be added here.

## 📂 Project Structure

```text
StartUpSphere/
│
├── app/
│   ├── Config/
│   ├── Controllers/
│   ├── Models/
│   └── Views/
│
├── public/
├── tests/
├── writable/
├── vendor/
├── .env
├── .gitignore
├── composer.json
├── spark
└── README.md
```

## 🎯 Project Purpose

StartUpSphere aims to provide a digital platform that facilitates connections between startup founders and mentors, supporting startup development through accessible mentorship and consultation services.

## 👩‍💻 Developer

Developed as a web application project using CodeIgniter 4 and MySQL.

---

**StartUpSphere – Connecting Startups with the Right Mentors.**