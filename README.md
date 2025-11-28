# Frontend (Symfony) and Backend (Phoenix) Apps 


## Run project locally

### 1. Build containers
```bash
docker-compose up --build
```

### 2. Install dependencies in Symfony 
From main directory of Symfony application, run the dependencies installation process.
```bash
composer install
```
or
```bash
docker exec -t symfony_app sh -c "composer install"
```

### 3. Run migrations in Phoenix
From main directory of Phoenix application, run doctrine migrations.

```bash
docker exec -t phoenix_api sh -c "mix ecto.migrate"
```
or simply clik button on local root page: http://localhost:4000/


### 4. Open browser


## Symfony frontend
```bash
User index page: http://localhost:8000/users
```
## Phoenix backend api
```bash
GET user: http://localhost:4000/api/users/1
```
```bash
GET users: http://localhost:4000/api/users
```
```bash
PUT user: http://localhost:4000/api/users/1
```
```bash
POST user: http://localhost:4000/api/users
```
```bash
DELETE user: http://localhost:4000/api/users/1
```
