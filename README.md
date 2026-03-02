# StageOps - Stage Management System

A comprehensive web application for managing live stage events, crew, equipment, budget, and more.

## Features

- **Dashboard** - Real-time overview of stage operations with KPI metrics
- **Event Management** - Create and manage stage events
- **Stage Schedule** - View and manage stage availability and bookings
- **Crew Management** - Track and assign team members
- **Equipment Inventory** - Manage equipment and inventory levels
- **Vendors** - Manage vendor relationships and contracts
- **Budget Tracking** - Monitor event budgets and expenses
- **Reports & Analytics** - Generate detailed performance reports
- **User Authentication** - Secure login with role-based access control

## Technology Stack

- **Backend**: PHP 8.2+
- **Database**: MySQL with MariaDB
- **Frontend**: HTML5, CSS3, JavaScript ES6+
- **Icons**: Font Awesome 6.4.0
- **Theme**: Dark Mode Professional UI

## Project Structure

```
/stage-management-system/
├── index.php                 # Main dashboard
├── events.php               # Event management
├── schedule.php             # Stage schedule
├── crew.php                 # Crew management
├── equipment.php            # Equipment inventory
├── vendors.php              # Vendor management
├── budget.php               # Budget tracking
├── reports.php              # Reports & analytics
├── settings.php             # User settings
├── login.php                # Authentication
├── register.php             # Registration
├── logout.php               # Logout
├── css/
│   └── style.css            # Main stylesheet (1200+ lines)
├── js/
│   └── main.js              # Interactive features
└── includes/
    ├── navbar.php           # Top navigation
    ├── sidebar.php          # Side menu
    ├── footer.php           # Footer
    ├── auth.php             # Authentication check
    └── db.php               # Database connection

/my project/
├── db_setup.php             # Database initialization script
├── stage_db.sql             # Database schema
└── includes/
    └── db.php               # Database configuration
```

## Installation

1. **Clone the repository**
   ```bash
   git clone https://github.com/rami-mataallah/stageops.git
   cd stageops
   ```

2. **Setup Database**
   - Navigate to `http://localhost/my%20project/db_setup.php`
   - This will automatically create the database and tables

3. **Access the application**
   - Open `http://localhost/stage-management-system/`
   - Login with sample credentials:
     - Email: `admin@stageops.local`
     - Password: `admin123`

## Features in Detail

### Dashboard
- 6 Key Performance Indicators (KPIs)
- Event timeline with Day/Week toggle
- Live stage status monitoring
- Crew management overview
- Equipment and budget widgets
- Real-time notifications

### Authentication
- Secure login/register system
- Password hashing with PHP's password_hash()
- Role-based access control (Admin/User)
- Session-based authentication

### Database
- MySQL InnoDB engine with UTF8MB4 charset
- Tables: users, demandes, notifications, tasks
- Auto-increment IDs and primary keys
- Foreign key relationships

## Getting Started

### Run Locally
```bash
1. Place project in htdocs folder
2. Start XAMPP (Apache + MySQL)
3. Open browser to http://localhost/stage-management-system/
4. Initialize database at http://localhost/my%20project/db_setup.php
```

### User Roles
- **Admin** - Full system access, can manage all operations
- **User** - Limited access to assigned operations

## API Endpoints

(To be implemented)
- `GET /api/events` - Retrieve all events
- `POST /api/events` - Create new event
- `GET /api/crew` - Retrieve crew members
- `GET /api/equipment` - Retrieve equipment list
- `GET /api/budget` - Get budget information

## Future Enhancements

- [ ] REST API implementation
- [ ] Real-time notifications (WebSocket)
- [ ] Advanced reporting with PDF export
- [ ] Mobile app version
- [ ] Equipment barcode scanning
- [ ] Crew scheduling automation
- [ ] Budget approval workflow
- [ ] Multi-language support

## Database Schema

### users
- Stores user accounts with roles and status

### demandes
- Manages internship/service requests

### notifications
- Tracks user notifications with read status

### tasks
- Manages tasks and to-do items

## Support

For issues or feature requests, please open an issue on GitHub.

## License

This project is open source and available under the MIT License.

## Author

Rami Mataallah

---

**Version**: 1.0.0  
**Last Updated**: March 3, 2026
