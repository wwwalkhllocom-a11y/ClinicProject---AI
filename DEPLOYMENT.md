# Clinic Project - Deployment Instructions

## Deployed on Render ✅

Live URL: https://clinicproject-ai.onrender.com

## Login Credentials (Test)

- **Email:** Abdulrahman@example.com
- **Password:** 123456789

## Setup Steps (Already Completed)

1. ✅ Code pushed to GitHub
2. ✅ Docker image built
3. ✅ Deployed on Render
4. ✅ SQLite database created
5. ✅ Migrations run automatically
6. ✅ Test data seeded

## Technology Stack

- **Framework:** Laravel 11
- **PHP:** 8.2
- **Database:** SQLite
- **Frontend:** Vue.js / Inertia
- **Server:** Apache
- **Hosting:** Render (Free tier)

## Project Features

- User authentication
- Patient management
- Appointment scheduling
- Treatment records
- Surgery tracking
- Payment processing

## Troubleshooting

### Login not working?
If the test user is not created, run these commands in Render Console:

```bash
php artisan migrate:fresh --seed --force
```

### Clear cache
```bash
php artisan cache:clear
php artisan config:cache
```

### View logs
Check **Logs** section in Render dashboard.

---

Created: January 23, 2026
