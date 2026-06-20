#Web PHP Lab05

Mini Bookstore Order DB App

## Requirements

- PHP >= 8.1
- MySQL
- Composer

## Installation

```bash
# 1. Clone project
cd web-php-lab05

# 2. Generate autoload (no external packages needed)
composer dump-autoload

# 3. Import database
mysql -u root -p < database/schema.sql
mysql -u root -p < database/seed.sql

# 4. Run server
php -S localhost:8000 -t public

# 5. Open browser
http://localhost:8000
```

## Routes

| Method | URL |
|--------|-----|
| GET | / |
| GET | /health |
| GET | /customers | 
| GET | /customers/create |
| POST | /customers/store | 
| GET | /customers/edit |
| POST | /customers/update | 
| POST | /customers/delete | 
| GET | /orders | 
| GET | /orders/create | 
| POST | /orders/store | 
| GET | /orders/edit | 
| POST | /orders/update | 
| POST | /orders/delete | 