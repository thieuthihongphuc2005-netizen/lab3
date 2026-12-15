Team Task Management Systemx
1. Project Introduction

A basic Task Management REST API developed using PHP and Laravel.

This project allows users to manage tasks through RESTful API endpoints.

2. Technologies
PHP 8.3
Laravel
SQLite
Git
GitHub
Docker
Postman
PHPUnit
3. Project Features
Create task
View all tasks
View task details
Update task
Delete task
Filter tasks by status
Filter tasks by assignee
Validate task information
4. Installation

Clone the project:

bash
git clone YOUR_GITHUB_REPOSITORY
cd lab3


Install dependencies:

bash
composer install


Create environment file:

bash
cp .env.example .env


Generate application key:

bash
php artisan key:generate

5. Database Configuration

Create SQLite database:

bash
touch database/database.sqlite


Configure .env:

env
DB_CONNECTION=sqlite
DB_DATABASE=database/database.sqlite


Run migrations:

bash
php artisan migrate

6. Running the Application

Start Laravel:

bash
php artisan serve


Application URL:

http://localhost:8000

7. API Documentation
Method	Endpoint	Description
GET	/api/tasks	Get all tasks
POST	/api/tasks	Create a task
GET	/api/tasks/{id}	Get task details
PUT	/api/tasks/{id}	Update a task
PATCH	/api/tasks/{id}	Partially update a task
DELETE	/api/tasks/{id}	Delete a task
GET	/api/health	Health check

Valid task statuses:

todo
in_progress
completed
8. Testing

Run tests:

bash
php artisan test

9. Docker

Build Docker image:

bash
docker compose build


Start container:

bash
docker compose up -d


Check containers:

bash
docker ps


View logs:

bash
docker compose logs api


Stop containers:

bash
docker compose down


The SQLite database is persisted using a Docker volume mapping.

10. Team Members
Name	Responsibilities
Student 1	Backend API
Student 2	Database
Student 3	Testing
Student 4	Docker and Documentation

Replace the example names with actual team members and responsibilities.

11. License

This project is licensed under the MIT License.
