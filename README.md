# Categories Management App

A Symfony 6.4 application for managing categories with sorting functionality.

## Requirements

- Docker & Docker Compose

## Quick Start

```bash
# 1. Build and start containers
docker compose up -d --build

# 2. Run database migrations
docker compose exec app php bin/console doctrine:migrations:migrate --no-interaction

# 3. Load sample data (optional)
docker compose exec app php bin/console doctrine:fixtures:load --no-interaction
```

The application will be available at: **http://localhost:8000**

## Docker Services

| Service | Description | Port |
|---------|-------------|------|
| app | Symfony application | 8000 |
| db | PostgreSQL 16 database | 5432 |

### Database credentials

- Host: `db`
- Database: `symfony`
- User: `symfony`
- Password: `symfony`
