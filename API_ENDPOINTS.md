# AGS Dashboard - API Endpoints (Future Development)

This document outlines potential REST API endpoints for future mobile apps and third-party integrations.

## 1. Authentication Endpoints

### POST /api/auth/login
Login user and receive API token
```json
Request:
{
    "email": "mechanic@ags.local",
    "password": "password"
}

Response:
{
    "success": true,
    "token": "1|abcdef123456...",
    "user": {
        "id": 1,
        "name": "John Mechanic",
        "email": "mechanic@ags.local",
        "role": "mechanic"
    }
}
```

### POST /api/auth/logout
Logout and invalidate token
```
Response: { "success": true }
```

### POST /api/auth/refresh
Refresh authentication token
```
Response:
{
    "success": true,
    "token": "new_token_here"
}
```

## 2. Dashboard Endpoints

### GET /api/dashboard/stats
Get dashboard statistics based on user role
```json
Response:
{
    "success": true,
    "data": {
        "total_users": 25,
        "total_vehicles": 45,
        "total_appointments": 120,
        "total_revenue": 450000.00
    }
}
```

### GET /api/dashboard/charts/:type
Get chart data for specific chart type
```
Parameters:
- type: revenue|appointments|jobs|hours
- days: 7|30 (default: 30)

Response:
{
    "success": true,
    "labels": ["Jan 1", "Jan 2", ...],
    "data": [100, 250, 350, ...]
}
```

### GET /api/dashboard/alerts
Get system alerts and warnings
```json
Response:
{
    "success": true,
    "alerts": [
        {
            "type": "low_stock",
            "count": 5,
            "message": "5 parts below minimum stock"
        },
        {
            "type": "overdue_invoice",
            "count": 3,
            "message": "3 invoices overdue"
        }
    ]
}
```

## 3. Job Card Endpoints

### GET /api/job-cards
List all job cards (with pagination)
```
Parameters:
- status: open|in-progress|completed (optional)
- technician_id: number (optional)
- page: 1
- per_page: 15

Response:
{
    "data": [
        {
            "id": 1,
            "job_card_number": "JC-001",
            "vehicle": { "id": 1, "make": "Toyota" },
            "status": "in-progress",
            "created_at": "2024-01-15T10:30:00Z"
        }
    ],
    "pagination": {
        "total": 50,
        "per_page": 15,
        "current_page": 1
    }
}
```

### GET /api/job-cards/:id
Get single job card details
```json
Response:
{
    "success": true,
    "data": {
        "id": 1,
        "job_card_number": "JC-001",
        "vehicle": {...},
        "technician": {...},
        "work_bay": {...},
        "status": "in-progress",
        "start_time": "2024-01-15T08:00:00Z",
        "tasks": [
            {
                "id": 1,
                "description": "Engine diagnostics",
                "status": "completed"
            }
        ],
        "parts_used": [...]
    }
}
```

### PATCH /api/job-cards/:id
Update job card status or details
```json
Request:
{
    "status": "quality-check",
    "notes": "Engine service completed"
}

Response: { "success": true, "data": {...} }
```

### POST /api/job-cards/:id/start
Start work on a job card
```json
Response:
{
    "success": true,
    "data": {
        "id": 1,
        "status": "in-progress",
        "start_time": "2024-01-15T10:30:00Z"
    }
}
```

### POST /api/job-cards/:id/complete
Mark job card as complete
```json
Response:
{
    "success": true,
    "data": {...}
}
```

## 4. Task Endpoints

### GET /api/tasks
List all tasks for technician
```
Parameters:
- job_card_id: number (optional)
- status: pending|in-progress|completed (optional)

Response:
{
    "data": [...],
    "total": 15
}
```

### GET /api/tasks/:id
Get single task details
```json
Response:
{
    "success": true,
    "data": {
        "id": 1,
        "description": "Replace brake pads",
        "status": "in-progress",
        "estimated_hours": 2,
        "job_card": {...}
    }
}
```

### PATCH /api/tasks/:id
Update task status
```json
Request:
{
    "status": "completed"
}

Response: { "success": true, "data": {...} }
```

### POST /api/tasks/:id/complete
Mark task as complete
```json
Request:
{
    "notes": "Brake pads replaced successfully"
}

Response: { "success": true }
```

## 5. Time Log Endpoints

### POST /api/time-logs
Create time log entry
```json
Request:
{
    "job_card_id": 1,
    "task_id": 1,
    "start_time": "2024-01-15T10:30:00Z",
    "end_time": "2024-01-15T12:30:00Z",
    "notes": "Replaced engine oil"
}

Response:
{
    "success": true,
    "data": {
        "id": 1,
        "duration_minutes": 120,
        "created_at": "2024-01-15T12:31:00Z"
    }
}
```

### GET /api/time-logs/today
Get today's time logs for current technician
```json
Response:
{
    "data": [...],
    "total_hours": 8.5
}
```

## 6. Appointment Endpoints

### GET /api/appointments
List appointments
```
Parameters:
- date: YYYY-MM-DD (optional)
- status: pending|confirmed|completed (optional)
- customer_id: number (optional)
- page: 1
- per_page: 15

Response:
{
    "data": [...],
    "pagination": {...}
}
```

### GET /api/appointments/:id
Get appointment details
```json
Response:
{
    "success": true,
    "data": {
        "id": 1,
        "appointment_number": "APT-001",
        "customer": {...},
        "vehicle": {...},
        "appointment_date": "2024-01-20",
        "appointment_time": "09:00",
        "status": "confirmed",
        "description": "Regular service"
    }
}
```

### POST /api/appointments
Create new appointment
```json
Request:
{
    "customer_id": 1,
    "vehicle_id": 1,
    "appointment_date": "2024-01-20",
    "appointment_time": "09:00",
    "description": "Regular service"
}

Response:
{
    "success": true,
    "data": {
        "id": 1,
        "appointment_number": "APT-XXX"
    }
}
```

### PATCH /api/appointments/:id
Update appointment
```json
Request:
{
    "status": "confirmed",
    "notes": "Customer confirmed"
}

Response: { "success": true }
```

## 7. Invoice Endpoints

### GET /api/invoices
List invoices
```
Parameters:
- status: draft|sent|paid|overdue
- customer_id: number (optional)
- from_date: YYYY-MM-DD (optional)
- to_date: YYYY-MM-DD (optional)

Response:
{
    "data": [...],
    "summary": {
        "total_amount": 500000,
        "paid_amount": 350000,
        "pending_amount": 150000,
        "overdue_amount": 25000
    }
}
```

### GET /api/invoices/:id
Get invoice details with line items
```json
Response:
{
    "success": true,
    "data": {
        "id": 1,
        "invoice_number": "INV-001",
        "customer": {...},
        "issue_date": "2024-01-10",
        "due_date": "2024-01-25",
        "line_items": [...],
        "subtotal": 100000,
        "tax_amount": 16000,
        "total_amount": 116000,
        "status": "sent"
    }
}
```

### POST /api/invoices/:id/send
Send invoice to customer
```json
Request:
{
    "email": "customer@email.com"
}

Response: { "success": true, "message": "Invoice sent" }
```

### POST /api/invoices/:id/payments
Record payment for invoice
```json
Request:
{
    "amount": 58000,
    "payment_method": "mpesa|bank|cash|check",
    "reference": "MPE-123-ABC",
    "notes": "Partial payment"
}

Response:
{
    "success": true,
    "data": {
        "id": 1,
        "amount": 58000,
        "invoice": {
            "total_amount": 116000,
            "balance_due": 58000,
            "status": "partial"
        }
    }
}
```

## 8. Quote Endpoints

### GET /api/quotes
List quotes
```
Parameters:
- status: draft|sent|accepted|rejected|expired
- customer_id: number (optional)

Response:
{
    "data": [...],
    "summary": {
        "total_value": 250000,
        "accepted": 5,
        "pending": 3
    }
}
```

### POST /api/quotes
Create quote from job card
```json
Request:
{
    "job_card_id": 1,
    "expiration_days": 7
}

Response:
{
    "success": true,
    "data": {
        "id": 1,
        "quote_number": "QT-001",
        "total_amount": 50000,
        "status": "draft"
    }
}
```

### PATCH /api/quotes/:id
Update quote
```json
Request:
{
    "status": "sent",
    "notes": "Sent to customer"
}

Response: { "success": true }
```

## 9. Customer Endpoints

### GET /api/customers
List customers
```
Parameters:
- search: string (name/email/phone)
- page: 1
- per_page: 15

Response:
{
    "data": [...],
    "pagination": {...}
}
```

### GET /api/customers/:id
Get customer profile with vehicles and appointment history
```json
Response:
{
    "success": true,
    "data": {
        "id": 1,
        "name": "John Doe",
        "phone": "+254701234567",
        "email": "john@email.com",
        "vehicles": [...],
        "recent_appointments": [...],
        "total_spent": 450000,
        "preferred_service_advisor": {...}
    }
}
```

### POST /api/customers
Create new customer
```json
Request:
{
    "name": "Jane Smith",
    "phone": "+254702345678",
    "email": "jane@email.com",
    "address": "123 Main St"
}

Response:
{
    "success": true,
    "data": {
        "id": 1,
        "customer_number": "CUST-001"
    }
}
```

## 10. Vehicle Endpoints

### GET /api/vehicles
List vehicles
```
Parameters:
- customer_id: number (optional)
- search: string (make/model/reg)

Response:
{
    "data": [...],
    "total": 45
}
```

### GET /api/vehicles/:id
Get vehicle details with service history
```json
Response:
{
    "success": true,
    "data": {
        "id": 1,
        "owner": {...},
        "make": "Toyota",
        "model": "Camry",
        "registration_number": "KEN-123ABC",
        "vin": "WVWZZZ...",
        "service_history": [...],
        "last_service": "2024-01-10",
        "mileage": 75000
    }
}
```

## 11. Part Management Endpoints

### GET /api/parts
List parts/inventory
```
Parameters:
- category: engine|brakes|electrical
- search: string
- low_stock: boolean (show only low stock)

Response:
{
    "data": [...],
    "inventory_summary": {
        "total_value": 500000,
        "low_stock_items": 5
    }
}
```

### GET /api/parts/:id
Get part details
```json
Response:
{
    "success": true,
    "data": {
        "id": 1,
        "part_number": "PT-001",
        "description": "Engine Oil",
        "category": "fluids",
        "unit_price": 1200,
        "stock_quantity": 45,
        "minimum_stock": 10,
        "supplier": {...}
    }
}
```

### PATCH /api/parts/:id/stock
Update part stock
```json
Request:
{
    "quantity": -5,
    "reference": "JC-001",
    "notes": "Used for job card JC-001"
}

Response:
{
    "success": true,
    "data": {
        "stock_quantity": 40,
        "value": 48000
    }
}
```

## 12. Reports Endpoints

### GET /api/reports/revenue
Revenue report
```
Parameters:
- from_date: YYYY-MM-DD
- to_date: YYYY-MM-DD
- group_by: daily|weekly|monthly

Response:
{
    "success": true,
    "data": {
        "total_revenue": 500000,
        "paid": 450000,
        "pending": 50000,
        "breakdown": [{...}]
    }
}
```

### GET /api/reports/technician-performance
Technician performance report
```
Parameters:
- technician_id: number
- from_date: YYYY-MM-DD
- to_date: YYYY-MM-DD

Response:
{
    "success": true,
    "data": {
        "technician": {...},
        "jobs_completed": 25,
        "total_hours": 160,
        "revenue_generated": 85000,
        "quality_pass_rate": "95%",
        "average_job_duration": "6.4 hours"
    }
}
```

### GET /api/reports/inventory
Inventory report
```json
Response:
{
    "success": true,
    "data": {
        "total_items": 150,
        "total_value": 500000,
        "low_stock_items": [{...}],
        "top_used_parts": [{...}]
    }
}
```

## 13. Notification Endpoints

### GET /api/notifications
Get user notifications
```
Parameters:
- unread_only: boolean
- limit: 10

Response:
{
    "data": [...],
    "unread_count": 3
}
```

### PATCH /api/notifications/:id/read
Mark notification as read
```
Response: { "success": true }
```

### POST /api/notifications/mark-all-read
Mark all notifications as read
```
Response: { "success": true }
```

## 14. Settings Endpoints

### GET /api/settings
Get system settings (admin only)
```json
Response:
{
    "success": true,
    "data": {
        "business_name": "AGS Garage",
        "tax_rate": 16,
        "currency": "KES",
        "phone": "+254701234567"
    }
}
```

### PATCH /api/settings
Update system settings (admin only)
```json
Request:
{
    "business_name": "AGS Garage Ltd",
    "tax_rate": 16
}

Response: { "success": true }
```

## 15. Activity Log Endpoints

### GET /api/activity-logs
Get system activity logs (admin only)
```
Parameters:
- user_id: number (optional)
- action: create|update|delete
- days: 7|30

Response:
{
    "data": [
        {
            "id": 1,
            "user": "John Mechanic",
            "action": "updated",
            "entity": "JobCard",
            "entity_id": 5,
            "changes": {"status": ["in-progress", "completed"]},
            "timestamp": "2024-01-15T15:30:00Z"
        }
    ]
}
```

## Authentication & Authorization

All API endpoints (except `/api/auth/login`) require:

1. **Bearer Token in Authorization Header**
   ```
   Authorization: Bearer {token}
   ```

2. **Role-Based Access Control**
   ```
   Admin: All endpoints
   Secretary/Service Advisor: Appointments, Quotes, Invoices, Customers, Vehicles
   Mechanic/Technician: Job Cards, Tasks, Time Logs
   Customer: Own vehicles, invoices, appointments (read-only)
   ```

## Error Responses

All error responses follow this format:

```json
{
    "success": false,
    "error": "Error message",
    "code": 400,
    "details": {} // Optional detailed error info
}
```

Common error codes:
- 400: Bad Request
- 401: Unauthorized (missing/invalid token)
- 403: Forbidden (insufficient permissions)
- 404: Not Found
- 422: Validation Error
- 500: Server Error

## Rate Limiting

- 60 requests per minute per IP
- 300 requests per minute per authenticated user

## Pagination

Default pagination: 15 items per page

```json
{
    "data": [...],
    "pagination": {
        "total": 150,
        "per_page": 15,
        "current_page": 1,
        "last_page": 10,
        "from": 1,
        "to": 15
    }
}
```

## Future Enhancements

1. **WebSocket endpoints** for real-time updates
2. **Batch operations** (POST /api/batch)
3. **GraphQL interface** as alternative to REST
4. **File upload endpoints** (receipts, photos)
5. **SMS/Email notification API**
6. **Payment gateway integration** (M-Pesa, Stripe)
7. **Analytics export** (CSV, PDF, Excel)
