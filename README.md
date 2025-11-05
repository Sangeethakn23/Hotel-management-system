# Hotel Management System

A web-based hotel management system that allows customers to book rooms and administrators to manage rooms and bookings.

## Features

- User Authentication (Login/Register)
- Room Management (Add/Edit/Delete rooms)
- Room Booking System
- Booking Management
- Admin Dashboard
- Responsive Design

## Requirements

- PHP 7.4 or higher
- MySQL 5.7 or higher
- Web server (Apache/Nginx)

## Installation

1. Clone the repository to your web server directory:
```bash
git clone https://github.com/yourusername/hotel-management.git
```

2. Create a MySQL database and import the database structure:
```bash
mysql -u root -p < database.sql
```

3. Configure the database connection in `config.php`:
```php
$host = "localhost";
$username = "your_username";
$password = "your_password";
$database = "hotel_management";
```

4. Create an `uploads` directory in the root folder and set appropriate permissions:
```bash
mkdir uploads
chmod 777 uploads
```

5. Default admin credentials:
- Username: admin
- Password: admin123

## Directory Structure

```
hotel-management/
├── admin/
│   ├── manage_rooms.php
│   ├── manage_bookings.php
│   ├── add_room.php
│   └── edit_room.php
├── css/
│   └── style.css
├── uploads/
├── config.php
├── database.sql
├── index.php
├── login.php
├── register.php
├── logout.php
├── book_room.php
└── my_bookings.php
```

## Usage

1. Access the website through your web browser
2. Register a new account or login with existing credentials
3. Browse available rooms and make bookings
4. Admin users can access the admin panel to manage rooms and bookings

## Security Features

- Password hashing
- SQL injection prevention
- XSS protection
- Session management
- Input validation

## Contributing

1. Fork the repository
2. Create your feature branch
3. Commit your changes
4. Push to the branch
5. Create a new Pull Request

## License

This project is licensed under the MIT License - see the LICENSE file for details. 