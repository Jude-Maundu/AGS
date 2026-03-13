# AGS - Garage Management System Dashboard Setup Guide

## Overview
A complete, fully functioning three-tier admin/secretary/mechanic dashboard system with comprehensive features, charts, and real-time data visualization.

## 📁 Project Structure

### Controllers
- `app/Http/Controllers/DashboardController.php` - Main dashboard router
- `app/Http/Controllers/Admin/AdminDashboardController.php` - Admin dashboard with analytics
- `app/Http/Controllers/Admin/SecretaryDashboardController.php` - Secretary/CRM dashboard
- `app/Http/Controllers/Admin/MechanicDashboardController.php` - Mechanic job tracking dashboard

### Views
- `resources/views/layouts/dashboard.blade.php` - Master layout with sidebar
- `resources/views/dashboards/admin/index.blade.php` - Admin dashboard
- `resources/views/dashboards/secretary/index.blade.php` - Secretary dashboard
- `resources/views/dashboards/mechanic/index.blade.php` - Mechanic dashboard
- `resources/views/components/` - Reusable Blade components

### Models
All 25 models created with relationships in `app/Models/`

### Database
- Migrations in `database/migrations/`
- Seeder in `database/seeders/DashboardSeeder.php`

### Routes
- Routes configured in `routes/web.php` with role-based auth middleware

### Middleware
- Role-based access control in `app/Http/Middleware/CheckRole.php`
- Registered in `bootstrap/app.php`

---

## 🚀 Quick Start

### 1. Run Migrations
```bash
php artisan migrate
```

This creates all 27 tables including:
- roles, users, customers, vehicles
- appointments, job_cards, tasks
- parts, inventory, purchase orders
- invoices, quotes, payments
- time_logs, inspections, reminders
- And more...

### 2. Seed Database
```bash
php artisan db:seed
```

This creates:
- **5 customer accounts** with vehicles
- **Admin user** (admin@ags.local / password)
- **Secretary user** (secretary@ags.local / password)
- **2 Mechanic users** (mechanic1@ags.local, mechanic2@ags.local / password)
- **15+ Appointments** across different statuses
- **10+ Job cards** with tasks and time tracking
- **Quotes, Invoices, Payments** with realistic data
- **Parts inventory** with multiple suppliers
- **Service histories** with complete records

### 3. Start Development Server
```bash
php artisan serve
```

Access at: `http://localhost:8000`

### 4. Login with Test Accounts

#### Admin Dashboard
- **Email:** admin@ags.local
- **Password:** password
- **URL:** http://localhost:8000/admin/dashboard
- **Features:**
  - System-wide analytics and KPIs
  - 30-day revenue trends
  - User and vehicle management
  - Real-time appointment and job card status
  - Top technicians leaderboard
  - Quality control dashboard
  - Stock management alerts

#### Secretary Dashboard
- **Email:** secretary@ags.local
- **Password:** password
- **URL:** http://localhost:8000/secretary/dashboard
- **Features:**
  - Customer relationship management
  - Appointment scheduling overview
  - Quote and invoice management
  - Payment collection dashboard
  - Today's schedule at a glance
  - Pending items workflow
  - Revenue tracking

#### Mechanic Dashboard
- **Email:** mechanic1@ags.local (or mechanic2@ags.local)
- **Password:** password
- **URL:** http://localhost:8000/mechanic/dashboard
- **Features:**
  - Active job cards in real-time
  - Task management and tracking
  - Time logging system
  - Daily work schedule
  - Performance metrics
  - Quality inspection tracking
  - Parts usage logging
  - Personal productivity dashboard

---

## 🎨 Features by Dashboard

### Admin Dashboard
✅ **KPI Cards:**
- Total Users & Active Users
- Total Vehicles
- Today's Appointments
- This Month's Revenue
- Active Job Cards
- Pending Payments
- Low Stock Parts

✅ **Charts & Analytics:**
- 30-day revenue trend (line chart)
- Appointment status distribution (doughnut)
- Job card status breakdown (bar)
- Daily appointments volume (line)

✅ **Activity Feeds:**
- Recent invoices with amounts
- Recent job cards with status
- Recent appointments with customers

✅ **Top Performers:**
- Top technicians by completed jobs
- Most serviced vehicles
- Monthly performance tracking

### Secretary Dashboard
✅ **KPI Cards:**
- Today's Appointments
- Pending Quotes
- Pending Invoices
- This Month's Revenue
- Total Customers
- Confirmed Appointments
- Overdue Invoices

✅ **Tables & Lists:**
- Today's appointments table with customer/vehicle details
- Pending quotes preview
- Upcoming appointments with timeline
- Overdue invoices alert

✅ **Charts:**
- Appointment status pie chart
- Invoice status distribution
- Daily appointments trend
- Daily revenue collection

### Mechanic Dashboard
✅ **KPI Cards:**
- Active Job Cards
- Completed Today
- Pending Tasks
- Hours Logged Today
- This Month Completed
- Monthly Hours Worked
- Quality Checks Pending

✅ **Work Tracking:**
- Active job cards with bay assignment
- My pending tasks list
- Today's schedule
- Inspections to complete

✅ **Performance Metrics:**
- Jobs completed (monthly)
- Average time per job
- Quality pass rate
- Total parts used

✅ **Charts:**
- Job status donut chart
- Daily hours worked trend
- Daily completed jobs bar chart

---

## 🔐 Role-Based Access Control

| Role | Access | Features |
|------|--------|----------|
| **Admin** | All dashboards | System analytics, user management, reports |
| **Manager** | Admin dashboard | Operations oversight, inventory |
| **Secretary** | Secretary dashboard | CRM, appointments, invoices, quotes |
| **Service Advisor** | Secretary dashboard | Appointment booking, quotes, customer liaison |
| **Mechanic/Technician** | Mechanic dashboard | Job cards, task management, time tracking |
| **Cashier** | Secretary dashboard | Invoice and payment processing |
| **Customer** | Customer portal | View own vehicles, appointments, history |

---

## 📊 Dashboard Components

### Blade Components (Reusable)
- `x-nav-item` - Navigation menu item
- `x-nav-section` - Navigation section header
- `x-profile-card` - User profile summary
- `x-stat-card` - KPI statistics card

### Libraries Used
- **Tailwind CSS** - UI styling
- **Bootstrap Icons** - Icon set
- **Chart.js** - Charts and analytics
- **Alpine.js** - Lightweight interactivity

---

## 🛠️ Customization Guide

### Adding New Metrics to Admin Dashboard
Edit `app/Http/Controllers/Admin/AdminDashboardController.php`:

```php
private function getStats(): array
{
    return [
        'your_metric' => Model::where(...)->count(),
        // Add more metrics
    ];
}
```

Then use in view:
```blade
<x-stat-card 
    title="Your Metric" 
    :value="$stats['your_metric']" 
    icon="bi-icon-name" 
    bgColor="blue" 
/>
```

### Modifying Charts
Edit chart data in controller's `getChartData()` method, then update corresponding Canvas element in blade template.

### Styling
All styling uses Tailwind CSS utility classes. Modify `resources/views/layouts/dashboard.blade.php` or individual views.

---

## 📈 Data Relationships

```
User (1) ----< (N) Vehicle
User (1) ----< (N) Appointment (as advisor)
User (1) ----< (N) JobCard (as technician)
Customer (1) ----< (N) Appointment
Customer (1) ----< (N) Quote
Vehicle (1) ----< (N) JobCard
JobCard (1) ----< (N) Task
JobCard (1) ----< (N) TimeLog
Invoice (1) ----< (N) Payment
```

---

## 🔧 Troubleshooting

### Dashboard not loading
- Ensure migrations are run: `php artisan migrate`
- Check user role is assigned: `php artisan tinker` → `User::find(1)->role`
- Verify routes exist: `php artisan route:list`

### No data showing
- Run seeder: `php artisan db:seed`
- Check database connection in `.env`
- Verify models have proper relationships

### Charts not rendering
- Ensure Chart.js is loaded (check browser console)
- Verify data is passed to view (use `dd($charts)`)
- Check browser console for JavaScript errors

### Migration errors
- Drop all tables: `php artisan migrate:reset`
- Re-run migrations: `php artisan migrate`
- Re-seed if needed: `php artisan db:seed`

---

## 📝 API Endpoints (Future)

Dashboards currently use server-side rendering. For API:
```
GET  /api/admin/stats      - Admin statistics
GET  /api/secretary/stats  - Secretary statistics
GET  /api/mechanic/stats   - Mechanic statistics
GET  /api/charts/:type     - Chart data
```

---

## 🎯 Future Enhancements

- [ ] Real-time notifications using WebSockets
- [ ] PDF report generation
- [ ] Email report scheduling
- [ ] Mobile app version
- [ ] Advanced filtering and search
- [ ] Bulk operations
- [ ] Export to Excel functionality
- [ ] Dark mode theme
- [ ] Multi-language support
- [ ] Custom dashboard widgets
- [ ] Integration with M-Pesa API
- [ ] SMS notifications

---

## 📞 Support

For issues or questions:
1. Check the troubleshooting section
2. Review controller and model relationships
3. Check Laravel logs in `storage/logs/`
4. Verify database seeding completed successfully

---

## 📄 File Checklist

All required files created:
- ✅ Controllers (3)
- ✅ Views (6)
- ✅ Components (4)
- ✅ Middleware (1)
- ✅ Migrations (27)
- ✅ Seeders (1)
- ✅ Routes configured
- ✅ Models with relationships (25)

Ready for production-level testing!
