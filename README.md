# Blog Web Application

A blog web application built using Laravel and Blade for the admin dashboard
and Vue.js for the user-facing interface.
This project was developed to practice hybrid full-stack development,
combining server-rendered views with a modern JavaScript frontend.

---

## Features

### User Features (Vue.js)
- Login
- Browse blog posts
- View individual posts
- Responsive user interface

### Admin Features (Laravel Blade)
- Admin authentication and authorization
- Create blog posts
- Update existing posts
- Delete posts
- Manage published content via admin dashboard

---

## Tech Stack

- Frontend (User): HTML, CSS, TypeScript, jQuery, Bootstrap, Vue.js
- Backend: Laravel (Blade templating engine)
- Admin Panel: Laravel Blade
- Database: MySQL
- Authentication: Laravel Auth
- Version Control: Git

## What I learnt
- Building a hybrid web application using Blade and Vue.js
- Managing separate admin and user interfaces in one project
- Implementing authentication and authorization in Laravel
- Performing CRUD operations for blog posts
- Structuring MVC-based Laravel applications
- Integrating Vue.js with a Laravel backend

## Future Improvements
- Add commenting system
- Improve the payment system to make it more realistic
- Enhance overall UI/UX

---

## Installation

1. Clone the repository
```bash
git clone https://github.com/ZweYaung/Blog-Website.git
```
2. Move into the project directory
```bash
cd Blog-Website
```
3. Install PHP dependencies
```bash
composer install
npm install
```
4. Create a .env file
```bash
cp .env.example .env
```
5. Generate the application key
```bash
php artisan key:generate
```

6. Configure the database in the .env file
```bash
DB_DATABASE=your_database
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

7. Run database migrations
```bash
php artisan migrate
```

8. Start the development server
```bash
php artisan serve
npm run serve
```

9. Open your browser and visit <br>
Admin Dashboard:
http://127.0.0.1:8000 <br>
User Frontend:
http://localhost:5173 (or the port shown in terminal)
