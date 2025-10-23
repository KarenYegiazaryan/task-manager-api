# Laravel Task Manager API

A simple Laravel 10 API project to manage tasks, categories, tags, and users.

## Features
- User registration and login (Sanctum)
- CRUD for tasks, categories, and tags
- Assign tasks to users
- Update task status
- Email notifications when task is assigned
- Middleware to check permissions


## Installation & Setup

git clone https://github.com/KarenYegiazaryan/task-manager-api.git
cd task-manager-api

composer install

cp .env.example .env
php artisan key:generate

Open .env and set database credentials

php artisan migrate
php artisan db:seed

php artisan serve

POST /api/register to register a user
POST /api/login to login and get Bearer token
Use token in requests:
Authorization: Bearer <your_token_here>

GET/POST/PUT/PATCH/DELETE /api/tasks
GET/POST/PUT/DELETE /api/categories
GET/POST/PUT/DELETE /api/tags
PATCH /api/tasks/{id}/status

php artisan test
