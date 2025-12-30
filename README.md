# HybridPHP Application

A high-performance async PHP application built with HybridPHP Framework.

## Requirements

- PHP 8.1+
- MySQL 8.0+ or PostgreSQL 13+
- Redis 6.0+
- Composer 2.0+

## Installation

```bash
# Create new project
composer create-project hybridphp/skeleton my-app

# Navigate to project
cd my-app

# Configure environment
cp .env.example .env
# Edit .env with your settings

# Generate application key
php bin/hybrid key:generate

# Run database migrations
php bin/hybrid migrate

# Start the server
php bootstrap.php
```

## Quick Start

### Start Development Server

```bash
php bootstrap.php
# or
php bin/hybrid serve
```

Visit http://localhost:8080

### Available Commands

```bash
# Server management
php bin/hybrid serve              # Start development server
php bin/hybrid serve --port=9000  # Custom port

# Database
php bin/hybrid migrate            # Run migrations
php bin/hybrid migrate:rollback   # Rollback migrations
php bin/hybrid seed               # Run seeders

# Code generation
php bin/hybrid make:controller UserController
php bin/hybrid make:model User
php bin/hybrid make:middleware AuthMiddleware
php bin/hybrid make:migration create_users_table

# Cache
php bin/hybrid cache:clear        # Clear cache

# Health check
php bin/hybrid health:check       # Check application health
```

## Project Structure

```
my-app/
├── app/                    # Application code
│   ├── Controllers/        # HTTP controllers
│   ├── Models/             # Data models
│   ├── Middleware/         # Custom middleware
│   └── Services/           # Business logic
├── config/                 # Configuration files
├── database/               # Migrations and seeds
│   ├── migrations/
│   └── seeds/
├── routes/                 # Route definitions
│   ├── web.php
│   └── api.php
├── storage/                # Storage directory
│   ├── logs/
│   └── cache/
├── tests/                  # Test files
├── .env                    # Environment config
├── bootstrap.php           # Application entry
└── composer.json
```

## Documentation

- [Getting Started](https://docs.hybridphp.com/getting-started)
- [Routing](https://docs.hybridphp.com/routing)
- [Controllers](https://docs.hybridphp.com/controllers)
- [Database](https://docs.hybridphp.com/database)
- [Authentication](https://docs.hybridphp.com/authentication)
- [Caching](https://docs.hybridphp.com/caching)

## License

MIT License
