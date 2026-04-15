# 🦷 Dentila: Backend System (Laravel API)

<p align="center">
  <img src="https://img.shields.io/badge/Backend-Laravel%2012-red?style=for-the-badge&logo=laravel" />
  <img src="https://img.shields.io/badge/Language-PHP%208.2-blue?style=for-the-badge&logo=php" />
  <img src="https://img.shields.io/badge/API-RESTful-green?style=for-the-badge" />
  <img src="https://img.shields.io/badge/Auth-Sanctum-0EA5E9?style=for-the-badge" />
</p>

<p align="center">
  <strong>Robust Backend for Dental Clinic Management</strong><br>
  Damascus University – Faculty of Informatics Engineering - Project 2<br>
  <em>Final Grade: 85%</em>
</p>

---

## 📖 Overview

**Dentila Backend** is the core API engine for a dental clinic management system, built with **Laravel 12**.

It is designed to handle:
- 🗂️ Patient lifecycle and medical records
- 🗓️ Appointment scheduling and queue operations
- 🦷 Dental treatment planning and tracking
- 🔒 Role-based access control and secure authentication
- 🔔 Real-time notifications and reminders
- 📊 Reporting and data export

> 🎯 The project focuses on clean architecture, role isolation, and reliable clinic workflows.

---

## 👥 System Roles

### 1. 🧑‍💼 Manager
- Full administrative access across the platform.
- Manages employees, patients, categories, medications, and treatment plans.
- Controls reports, dashboard analytics, and system-level notifications.
- Can ban/unban users.

### 2. 👨‍⚕️ Doctor
- Manages patient treatments, treatment notes, medication plans, and evaluations.
- Accesses medical and dental details needed for diagnosis and follow-up.
- Manages personal working hours and monitors doctor-side appointments.
- Updates treatment progression and patient tooth status.

### 3. 🧑‍💻 Receptionist
- Handles front-desk operations and patient registration.
- Manages appointment booking and queue turns.
- Performs patient account deposits/withdrawals.
- Sends operational notifications when needed.

### 4. 🙋 Patient
- Registers and authenticates via phone and OTP flows.
- Books and manages personal appointments.
- Views personal treatment notes, medications, evaluations, and transactions.
- Uses check-in codes for queue/visit flow.

---

## ⚙️ Functional Modules (Implemented)

- ✅ Authentication and phone verification (OTP)
- ✅ Role and permission management (RBAC)
- ✅ Patient management
- ✅ Employee and doctor management
- ✅ Appointment scheduling and shift handling
- ✅ Queue turn and check-in system
- ✅ Treatment plans, steps, and substeps
- ✅ Treatment notes and patient-specific notes
- ✅ Medications and medication plans
- ✅ Patient financial accounts and transactions
- ✅ Notifications and event-driven reminders
- ✅ Reports (Dashboard, Patient, Patient Account)
- ✅ PDF and Excel exports
- ✅ Stripe payment intent and webhook integration

---

## 🔒 Non-Functional Highlights

### Security
- Laravel Sanctum authentication
- Spatie Permission for role-based access
- Ban/unban workflow using Banhammer

### Performance
- Layered architecture (Controller, Service, Repository)
- Filtered and paginated API responses
- Efficient query handling with Laravel + Spatie Query Builder

### Scalability
- Modular modules and separated business logic
- Queue-ready notifications and jobs
- API versioning with `/api/v1`

### Maintainability
- Clean folder organization
- Dedicated policies, requests, rules, and resources
- Reusable helpers and trait-based utilities

---

## 📄 Documentation

- For a detailed explanation of the system design, architecture, and requirements: 📂 [Project Report](./report%20of%20project%202%20-%20final.pdf)

- Postman Collection: [Dentila.postman_collection.json](Dentila.postman_collection.json)

---

## 🏗️ Backend Architecture

```bash
app/
├── Http/
│   ├── Controllers/
│   ├── Requests/
│   └── Resources/
├── Models/
├── Services/
├── Repositories/
├── Policies/
├── Rules/
├── Notifications/
├── Events/
├── Jobs/
└── Helpers/

routes/
├── api.php
└── api/v1.php

database/
├── migrations/
├── seeders/
└── factories/
```

---

## 🛠️ Technologies Used

| Technology | Version | Purpose |
| --- | --- | --- |
| Laravel | 12 | Backend Framework |
| PHP | 8.2+ | Core Language |
| MySQL | 5.7+ / 8.x | Database |
| Laravel Sanctum | - | API Authentication |
| Spatie Permission | - | Roles & Permissions |
| Spatie Query Builder | - | Filtering & Querying |
| ichtrojan/laravel-otp | - | OTP Verification |
| mchev/banhammer | - | User Banning |
| Pusher | - | Real-time Notifications |
| Stripe | - | Payment Integration |
| Laravel Excel | - | Excel Export |
| Dompdf | - | PDF Export |

---

## ⛓️ Runtime Requirements

- PHP >= 8.2
- Composer >= 2.x
- MySQL >= 5.7 or 8.x
- Node.js >= 18 (optional for assets)
- npm or yarn

### Required PHP Extensions
- OpenSSL
- PDO
- Mbstring
- Tokenizer
- XML
- Ctype
- JSON
- BCMath
- Fileinfo

---

## 🚀 How to Run the Backend

### 1. Install Dependencies
```bash
composer install
```

### 2. Setup Environment File
```bash
cp .env.example .env
```

### 3. Generate Application Key
```bash
php artisan key:generate
```

### 4. Configure Database
Edit `.env` file:

```env
DB_DATABASE=your_database
DB_USERNAME=root
DB_PASSWORD=your_password
```

### 5. Run Migrations & Seeders
```bash
php artisan migrate --seed
```

### 6. Install Frontend Assets (Optional)
```bash
npm install
npm run build
```

### 7. Start Development Server
```bash
php artisan serve
```

---

## 🌐 API Base URL

```text
http://127.0.0.1:8000/api/v1
```

---

## ✨ Key API Capabilities

- Role-specific authentication endpoints
- Patient, doctor, and employee profile flows
- Appointment availability and booking workflow
- Queue and check-in operations
- Treatment lifecycle and evaluation workflow
- Financial account transactions per patient
- Notification dispatch and real-time event channels
- Exportable operational reports (PDF/Excel)

---

## 👥 Development Team

- Mohamad Anas Albalah - Backend
- Mohammad Hosny Wees - Backend
- Leen Rabbou - Frontend
- Rima Alhaj Sattouf - Frontend
- Zaid Alshamaa - Web

---

## 🙏 Acknowledgment

Special thanks to:
- Damascus University  
- Faculty of Informatics Engineering  
- All instructors and mentors  

---

<div align="center">

Built with ❤️ using Laravel  
Dentila Backend System – 2025

</div>
