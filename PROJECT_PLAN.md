# Employee Time Tracking System - Project Plan

## Overview
Build a full-stack web application for employee time tracking and workforce management using ONLY native technologies (HTML, CSS, JavaScript, PHP, SQLite).

## Project Structure

```
TimeFlow/
├── public/                    # Web-accessible files
│   ├── index.php             # Main entry point
│   ├── login.php             # Login page
│   ├── dashboard.php         # Employee dashboard
│   ├── admin.php             # Admin dashboard
│   ├── projects.php          # Project tracking
│   ├── absences.php          # Absence management
│   ├── incidents.php         # Incident management
│   ├── employees.php         # Employee management (admin)
│   ├── schedules.php         # Schedule management (admin)
│   ├── reports.php           # Reports (admin)
│   ├── api/                  # API endpoints
│   │   ├── auth.php          # Authentication
│   │   ├── time.php          # Time tracking
│   │   ├── projects.php      # Project management
│   │   ├── absences.php      # Absence management
│   │   ├── incidents.php     # Incident management
│   │   ├── employees.php     # Employee management
│   │   ├── schedules.php     # Schedule management
│   │   └── reports.php       # Reports
│   ├── css/
│   │   ├── style.css         # Main styles
│   │   └── dashboard.css     # Dashboard specific styles
│   ├── js/
│   │   ├── main.js           # Main JavaScript
│   │   ├── dashboard.js      # Dashboard logic
│   │   ├── time-tracking.js  # Time tracking logic
│   │   ├── projects.js       # Project tracking logic
│   │   ├── absences.js       # Absence management logic
│   │   ├── incidents.js      # Incident management logic
│   │   └── admin.js          # Admin functionality
│   └── images/               # Icons and images
│
├── src/                      # PHP source code (NOT web-accessible)
│   ├── config/
│   │   ├── database.php      # Database connection
│   │   ├── auth.php          # Authentication functions
│   │   └── config.php        # Application configuration
│   ├── models/
│   │   ├── User.php          # User model
│   │   ├── TimeEntry.php     # Time entry model
│   │   ├── Break.php         # Break model
│   │   ├── Project.php       # Project model
│   │   ├── ProjectTimeLog.php # Project time log model
│   │   ├── Schedule.php      # Schedule model
│   │   ├── Incident.php      # Incident model
│   │   └── Absence.php       # Absence model
│   ├── controllers/
│   │   ├── AuthController.php
│   │   ├── TimeController.php
│   │   ├── ProjectController.php
│   │   ├── AbsenceController.php
│   │   ├── IncidentController.php
│   │   ├── EmployeeController.php
│   │   ├── ScheduleController.php
│   │   └── ReportController.php
│   └── helpers/
│       ├── helpers.php       # Utility functions
│       └── validation.php    # Input validation
│
├── templates/                # HTML templates (NOT web-accessible)
│   ├── header.php
│   ├── footer.php
│   ├── navbar.php
│   └── components/           # Reusable components
│       ├── clock-button.php
│       ├── status-display.php
│       └── time-summary.php
│
├── sql/                      # Database scripts
│   ├── schema.sql            # Database structure
│   ├── seed.sql              # Sample data
│   └── migrations/           # Database migrations
│
├── assets/                   # Static assets
│   ├── docs/                 # Documentation
│   └── backup/               # Database backups
│
├── .htaccess                 # Apache configuration
├── .gitignore
├── README.md
└── ENVIRONMENT_PLAN.md
```

## Database Schema

### Tables to Create:
1. **users** - Employee and admin users
2. **roles** - User roles (employee, admin)
3. **schedules** - Work schedules
4. **time_entries** - Clock-in/out records
5. **breaks** - Break tracking
6. **projects** - Project information
7. **project_time_logs** - Project time tracking
8. **incidents** - Time correction requests
9. **absences** - Absence requests
10. **holidays** - Company holidays

## Implementation Phases

### Phase 1: Foundation (Database & Backend)
- [ ] Create database schema
- [ ] Set up PHP configuration
- [ ] Create database connection
- [ ] Create basic models
- [ ] Set up authentication system

### Phase 2: Core Time Tracking
- [ ] Implement clock-in/out functionality
- [ ] Create break management
- [ ] Build time calculation logic
- [ ] Create dashboard API endpoints

### Phase 3: User Interface
- [ ] Create login page
- [ ] Build main dashboard
- [ ] Implement time tracking UI
- [ ] Add responsive CSS

### Phase 4: Advanced Features
- [ ] Project tracking system
- [ ] Absence management
- [ ] Incident management
- [ ] Schedule management

### Phase 5: Admin Features
- [ ] Employee management
- [ ] Admin dashboard
- [ ] Reports system
- [ ] Settings management

### Phase 6: Polish & Testing
- [ ] Error handling
- [ ] Input validation
- [ ] Security improvements
- [ ] Mobile responsiveness
- [ ] Performance optimization

## Key Features to Implement

### Authentication System
- User registration (admin only)
- Login/logout
- Session management
- Password hashing
- Role-based access control

### Time Tracking Core
- One-click clock-in/out
- Break start/end
- Real-time status display
- Time calculation (regular/overtime)
- Daily/weekly summaries

### Project Management
- Project creation/management
- Time allocation to projects
- Project time tracking
- Project reporting

### Absence Management
- Absence request submission
- Admin approval workflow
- Calendar view
- Absence types (vacation, sick, personal)

### Incident Management
- Time correction requests
- Admin approval workflow
- Incident history
- Automatic detection of issues

### Admin Features
- Employee management
- Schedule assignment
- Report generation
- System settings

## Technical Requirements

### Backend (PHP)
- Native PHP (no frameworks)
- SQLite database
- Session-based authentication
- REST-like API endpoints
- Input validation and sanitization
- Error handling

### Frontend
- Pure HTML/CSS/JavaScript
- Responsive design (mobile-first)
- Vanilla JavaScript (no frameworks)
- Fetch API for AJAX calls
- Local storage for offline support

### Security
- Password hashing (bcrypt)
- Input sanitization
- SQL injection prevention
- XSS protection
- Session security

## API Endpoints

### Authentication
- POST /api/auth/login
- POST /api/auth/logout
- GET /api/auth/me

### Time Tracking
- POST /api/time/clock-in
- POST /api/time/clock-out
- POST /api/time/break-start
- POST /api/time/break-end
- GET /api/time/status
- GET /api/time/history

### Projects
- GET /api/projects
- POST /api/projects
- PUT /api/projects/{id}
- DELETE /api/projects/{id}
- POST /api/projects/{id}/start-tracking
- POST /api/projects/{id}/stop-tracking

### Absences
- GET /api/absences
- POST /api/absences
- PUT /api/absences/{id}
- DELETE /api/absences/{id}

### Incidents
- GET /api/incidents
- POST /api/incidents
- PUT /api/incidents/{id}

### Employees (Admin)
- GET /api/employees
- POST /api/employees
- PUT /api/employees/{id}
- DELETE /api/employees/{id}

### Schedules (Admin)
- GET /api/schedules
- POST /api/schedules
- PUT /api/schedules/{id}
- DELETE /api/schedules/{id}

### Reports (Admin)
- GET /api/reports/time-summary
- GET /api/reports/project-summary
- GET /api/reports/employee-summary

## Next Steps
1. Create the database schema
2. Set up the project structure
3. Implement the authentication system
4. Build the core time tracking functionality
5. Create the user interface
6. Add advanced features
7. Implement admin features
8. Test and refine the application