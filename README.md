# 🏠 BhouseKeeper - Bhouse Management System

BhouseKeeper is a comprehensive boarding house management system designed for property owners. It combines a robust Laravel backend with a modern React frontend to provide a seamless experience for managing rooms, tenants, invoices, and payments.

## 🌟 Features

### 🏢 Property & Tenant Management
- **Room Management:** Track room capacity, occupancy, and rates.
- **Tenant Registration:** Manage tenant details (boarders), contact info, and room assignments.
- **Occupancy Monitoring:** Real-time tracking of available beds and rooms.

### 💸 Financial Management
- **Invoice Generation:** Automated and manual invoice creation (single or bulk).
- **Payment Processing:** Record payments via Cash, GCash, Bank Transfer, etc.
- **Advanced Payments:** Handle deposits and pre-payments.
- **Smart Status Updates:** Invoices auto-update to "Paid", "Partially Paid", or "Overpaid" based on payments.

### 📊 Analytics & Insights
- **Dashboard:** At-a-glance view of revenue, occupancy, and pending payments.
- **Visual Reports:** Interactive charts for monthly revenue, occupancy rates, and payment methods.

### 🔐 Security & Architecture
- **Authentication:** Secure token-based auth (Laravel Sanctum).
- **Role-Based Access:** Administrator (Property Owner) management.
- **Modern Stack:** Laravel 11 (API) + React 18 (Frontend) + Vite.

---

## 🔄 User Flow

The application follows a streamlined flow designed for efficiency:

### 1. 🌐 Landing & Authentication
- **Landing Page:** Features overview and "Get Started" call-to-action.
- **Login/Signup:** Secure entry point. New owners can sign up; returning owners log in.
  - *Demo Credentials:* `admin@example.com` / `password123`

### 2. 🖥️ Dashboard (Main Hub)
Upon login, the user lands on the Dashboard, which provides:
- **Global Search:** Find rooms, tenants, or invoices instantly.
- **Quick Stats:** Real-time summary of total rooms, boarders, and revenue.

### 3. 📦 Core Modules
The system is divided into functional modules accessible via tabs:

*   **🏠 Rooms:** Add, edit, or delete rooms. View occupancy status (Available/Full).
*   **👥 Boarders:** Manage tenant profiles. Assign them to rooms (auto-updates room capacity).
*   **📄 Invoices:** Create billing statements. Supports **Bulk Generation** for monthly rent.
*   **💰 Payments:** Record incoming transactions. Automatically links to invoices and updates their status.
*   **📈 Analytics:** Visualize business performance with dynamic charts.

### 4. ⚙️ Data Relationships
- **Room ↔ Boarder:** Adding a boarder decreases room capacity. Removing one increases it.
- **Boarder ↔ Invoice:** Invoices are linked to specific boarders.
- **Invoice ↔ Payment:** Payments are deducted from specific invoices.

---

## 🚀 Installation & Setup

Follow these steps to set up the project locally.

### Prerequisites
- **PHP** 8.2 or higher
- **Composer**
- **Node.js** and **NPM**
- **MySQL** or PostgreSQL

### Step-by-Step Guide

1.  **Clone the Repository**
    ```bash
    git clone <repository-url>
    cd AppDex
    ```

2.  **Backend Setup (Laravel)**
    ```bash
    # Install PHP dependencies
    composer install

    # Setup environment file
    cp .env.example .env
    # (Edit .env with your database credentials)

    # Generate Application Key
    php artisan key:generate

    # Run Database Migrations & Seeds
    php artisan migrate --seed
    ```

3.  **Frontend Setup (React + Vite)**
    ```bash
    # Install Node dependencies
    npm install
    ```

4.  **Running the Application**
    You need to run both the backend server and the frontend build tool.

    **Option A: Concurrent Run (Recommended)**
    ```bash
    npm run dev
    ```
    *(This script is configured to run `php artisan serve`, `php artisan queue:listen`, and `vite` simultaneously)*

    **Option B: Manual Run (Separate Terminals)**
    *Terminal 1 (Backend):*
    ```bash
    php artisan serve
    ```
    *Terminal 2 (Frontend/Vite):*
    ```bash
    npm run build
    ```

5.  **Access the App**
    Open your browser and visit: `http://localhost:8000` (or the URL provided in the terminal).

---

## 📡 API Documentation

The backend exposes a comprehensive RESTful API.

### Key Endpoints
- **Auth:** `/api/v1/auth/login`, `/api/v1/auth/logout`
- **Rooms:** `/api/v1/rooms` (GET, POST, PUT, DELETE)
- **Tenants:** `/api/v1/tenants`
- **Invoices:** `/api/v1/invoices`
- **Payments:** `/api/v1/payments`

*For full API details, requests, and responses, please refer to the internal `API_DOCUMENTATION.md` or the Postman collection included in the repo.*

---

## 🛠️ Tech Stack

- **Backend Framework:** Laravel 11
- **Frontend Library:** React 18
- **Build Tool:** Vite
- **Styling:** Tailwind CSS + Radix UI
- **Database:** MySQL
- **Authentication:** Laravel Sanctum

---

## 📄 License

This project is licensed under the MIT License.