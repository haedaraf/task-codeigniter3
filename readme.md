# CodeIgniter 3.1.13 Web Application

A web application built with CodeIgniter 3.1.13 framework, featuring user authentication (login/register) and dashboard functionality. The project uses Docker for containerized deployment with PHP 7.4, Apache, and MySQL 5.7.

## Features

- User Registration with form validation
- User Login with session management
- Dashboard (protected routes)
- User Logout functionality
- Responsive UI using Mazer Admin Dashboard template
- Docker containerization for easy deployment

## Requirements

Before running this project, make sure you have the following installed:

- **Docker** (version 20.10 or higher)
- **Docker Compose** (version 1.29 or higher)
- **Git** (optional, for cloning the repository)

## Installation & Setup

### 1. Clone the Repository

```bash
git clone https://github.com/haedaraf/task-codeigniter3.git
cd CodeIgniter-3.1.13
```

Or if you already have the project files, navigate to the project directory:

```bash
cd CodeIgniter-3.1.13
```

### 2. Configure Database (Optional)

The database configuration is already set up in `app/application/config/database.php` with the following default settings:

- **Host**: `db` (Docker service name)
- **Database**: `ci3`
- **Username**: `ci3user`
- **Password**: `ci3pass`
- **Port**: `3306` (internal), `3307` (external)

If you need to change these settings, edit `app/application/config/database.php`.

### 3. Create Database Tables

You need to create the `users` table in your database. Connect to the MySQL database and run:

```sql
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `email` varchar(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
```

### 4. Build and Start Docker Containers

Build and start the Docker containers:

```bash
docker-compose up -d --build
```

This command will:
- Build the PHP/Apache container with required extensions
- Start the MySQL 5.7 database container
- Mount the application files
- Expose the application on port 8080

### 5. Access the Application

Once the containers are running, access the application at:

- **Application URL**: http://localhost:8080
- **Database Port**: localhost:3307

## Running the Project

### Start Containers

```bash
docker-compose up -d
```

### Stop Containers

```bash
docker-compose down
```

### View Logs

```bash
# View all logs
docker-compose logs

# View logs for specific service
docker-compose logs app
docker-compose logs db
```

### Restart Containers

```bash
docker-compose restart
```

## Project Structure

```
CodeIgniter-3.1.13/
├── app/                          # Main application directory
│   ├── application/
│   │   ├── controllers/         # Controllers
│   │   │   ├── auth/
│   │   │   │   ├── Login.php    # Login controller
│   │   │   │   └── Register.php # Registration controller
│   │   │   └── Dashboard.php    # Dashboard controller
│   │   ├── views/               # View files
│   │   │   ├── auth/
│   │   │   │   ├── login.php
│   │   │   │   └── register.php
│   │   │   └── dashboard.php
│   │   └── config/              # Configuration files
│   └── system/                  # CodeIgniter system files
├── docker/
│   ├── apache/
│   │   └── vhost.conf           # Apache virtual host config
│   └── php/
│       └── Dockerfile           # PHP container definition
├── docker-compose.yml           # Docker Compose configuration
└── readme.md                    # This file
```

## Routes

- `/` - Dashboard (requires authentication)
- `/auth/login` - Login page
- `/auth/register` - Registration page
- `/auth/login/logout` - Logout (destroys session)

## Default Configuration

- **Base URL**: http://localhost:8080/
- **Database Host**: db (Docker service name)
- **Database Name**: ci3
- **Database User**: ci3user
- **Database Password**: ci3pass
- **Application Port**: 8080
- **Database Port**: 3307 (external)

## Troubleshooting

### Port Already in Use

If port 8080 is already in use, you can change it in `docker-compose.yml`:

```yaml
ports:
  - "8081:80"  # Change 8080 to your preferred port
```

Then update `app/application/config/config.php`:

```php
$config['base_url'] = 'http://localhost:8081/';
```

### Database Connection Issues

1. Make sure the database container is running: `docker-compose ps`
2. Check database logs: `docker-compose logs db`
3. Verify database credentials in `app/application/config/database.php`

### Permission Issues

If you encounter permission issues, you may need to adjust file permissions:

```bash
sudo chown -R $USER:$USER app/
```

## Technologies Used

- **Framework**: CodeIgniter 3.1.13
- **PHP**: 7.4
- **Web Server**: Apache 2.4
- **Database**: MySQL 5.7
- **Containerization**: Docker & Docker Compose
- **Frontend Template**: Mazer Admin Dashboard

## Author

**Haedar Af**

This project was developed as a web application using CodeIgniter 3 framework with Docker containerization for easy deployment and development.

---

## License

This project uses CodeIgniter 3.1.13, which is licensed under the MIT License. Please refer to the CodeIgniter license for more information.

## Support

For issues related to:
- **CodeIgniter Framework**: Visit [CodeIgniter Documentation](https://codeigniter.com/userguide3/)
- **Docker**: Visit [Docker Documentation](https://docs.docker.com/)
- **Project-specific issues**: Please create an issue in the repository
