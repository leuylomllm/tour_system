<<<<<<< HEAD
# 📘 Tour Booking System

## 📌 Project Description

This is a simple Tour Booking System built with Laravel.

The system allows:

- Manage Tours (CRUD)
- Create Bookings
- Auto-calculate total price
- User authentication with roles (Spatie)
- Dashboard with statistics

---

## 🗄️ Database Tables

### Users

- Default Laravel authentication table

### Tours

- name
- description
- price
- start_date
- end_date
- status

### Bookings

- tour_id
- customer_name
- customer_email
- people_count
- total_price

Relationship:

- A booking belongs to a tour.

---

## ⚙️ Setup Instructions

1. Clone project
2. Run:

```bash
composer install
```

3. Copy `.env` file and configure database
4. Run:

```bash
php artisan key:generate
php artisan migrate
php artisan serve
```

---

## 📅 Development Summary

### Day 1 -- Setup & Basic CRUD

- Laravel setup
- Tour CRUD
- Implemented Tour CRUD:
    - Create

    - Read

    - Update

    - Delete

- Implemented Tour Types CRUD:
    - Create

    - Read

    - Update

    - Delete

- Form validation

### Day 2

- Created Bookings table
- Relationship between tours and bookings
- Auto-calculation:
  `total_price = people_count × tour price`
- Displayed bookings per tour

### Day 3

- Authentication (Laravel UI)
- Implemented role management using Spatie
- Created dashboard showing:
    - Total Tours
    - Total Bookings
    - Total Income (sum of total_price)
    - Show Bookings Per Month chart to visualize monthly bookings

---
=======
# tour_system
>>>>>>> 849815f603d2420ba5773a7f1e718d279d805fc0
