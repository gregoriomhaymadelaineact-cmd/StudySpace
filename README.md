# StudySpace: A Study Planner and Timer System

A web-based study planner and timer built with PHP, Laravel, MySQL, and Bootstrap to help students organize academic tasks, track submission deadlines, monitor study time, and review completed activities.

## Features
- **To-Do List & Task Deadlines:** Create, view, edit, and delete academic tasks with submission dates and times.
- **Study Timer:** Built-in countdown timer (Start, Pause, Reset) for monitoring study sessions.
- **Task History:** View tasks marked as completed.

## Installation Steps
1. Clone the repository: `git clone <your-repo-link>`
2. Navigate to the project folder: `cd StudySpace`
3. Install dependencies: `composer install`
4. Copy `.env.example` to `.env` and configure your MySQL database (`DB_DATABASE=studyspace`).
5. Generate app key: `php artisan key:generate`
6. Run migrations: `php artisan migrate`
7. Start the server: `php artisan serve`