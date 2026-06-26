# PersonaLoop

PersonaLoop is a web-based habit tracker and mental wellness application designed as a game experience.  
Users select a daily persona based on emotional state, complete quests, write journal entries, maintain streaks, and progress through XP, bond, and achievement systems.

This project was developed for **CSE470 – Software Development**.

---

## Project Overview

PersonaLoop combines self-reflection and habit formation through a gamified loop:

1. User logs in
2. User selects a daily persona
3. User receives insight-driven guidance
4. User completes quests
5. User journals daily
6. User earns progression rewards
7. User tracks growth through profile and admin-managed systems

The result is a structured system for consistency, emotional awareness, and behavioral improvement.

---

## Core Features

### 1. Daily Persona Selection
- Users select a persona that reflects their current mood or energy.
- Persona usage contributes to progression systems.
- Personas function as the emotional context for user activity.

### 2. XP and Bond Progression
- XP rewards ongoing platform engagement.
- Bond points track relationship/progression with individual personas.
- Progression data supports long-term retention and growth tracking.

### 3. Insight System
- Persona-related insight content is managed through the application.
- Insights support guidance, reflection, and daily motivation.

### 4. Quest System
- Users complete quests as habit-forming actions.
- Quest completion drives XP progression.
- Quest management is supported through admin CRUD flows.

### 5. Streak Tracking
- Daily consistency is tracked through streak logic.
- Streak behavior is integrated into the progression experience.

### 6. Journaling System
- Users create daily journal entries.
- Journaling is integrated into wellness and progression behavior.

### 7. Profile Management
- Users can view and update profile information.
- Users can delete accounts through profile controls.

### 8. Achievement Management
- Achievement entities are managed through admin workflows.
- Achievements support long-term user incentive structure.

### 9. Admin Panel
- Protected admin dashboard and route group.
- Admin CRUD modules for:
  - Insights
  - Quests
  - Achievements
  - Personas
  - Users
- Admin role assignment available through user management actions.

---

## Implemented Application Routes

### Public
- `GET /` — Welcome page

### Authenticated User
- `GET /dashboard`
- `GET /profile`
- `POST /profile/update-info`
- `DELETE /profile/delete`
- `GET /select-persona`
- `POST /select-persona`
- `GET /journal`
- `POST /journal`
- `POST /quests/{quest}/complete`

### Admin (auth + admin middleware, `/admin` prefix)
- `GET /admin` dashboard
- Resource routes:
  - `/admin/insights`
  - `/admin/quests`
  - `/admin/achievements`
  - `/admin/personas`
  - `/admin/users`
- `PATCH /admin/users/{user}/make-admin`

---

## Tech Stack

### Backend
- PHP 8.2
- Laravel 12
- Laravel Tinker

### Frontend
- Blade templating
- Vite
- Tailwind CSS
- Alpine.js
- Axios
- PostCSS
- Autoprefixer

### Development and Quality Tools
- PHPUnit 11
- Laravel Pint
- Laravel Sail
- Laravel Pail
- Laravel IDE Helper
- Faker
- Mockery
- Collision

---

## Repository Language Composition

- PHP: 85.8%
- Blade: 14.0%
- Other: 0.2%

---

## Project Structure

- `app/` — Application logic, controllers, models
- `routes/` — Route definitions
- `resources/` — Blade views and frontend source
- `database/` — Migrations, factories, seeders
- `config/` — Framework configuration
- `public/` — Public web root
- `tests/` — Automated tests

---

## Installation and Setup

### Prerequisites
- PHP 8.2+
- Composer
- Node.js and npm
- MySQL or SQLite

### Steps
```bash
git clone https://github.com/katisit0/CSE470_Project_PersonaLoop.git
cd CSE470_Project_PersonaLoop

composer install
npm install
cp .env.example .env
php artisan key:generate
```

Set database credentials in `.env`, then run:

```bash
php artisan migrate
```

Start development services:

```bash
composer run dev
```

This starts:
- Laravel application server
- Queue listener
- Vite development server

Build frontend assets for production:

```bash
npm run build
```

---

## Testing

Run the full test suite:

```bash
composer test
```

or

```bash
php artisan test
```

---

## License

**MIT License**

Copyright (c) 2026 katisit0

Permission is hereby granted, free of charge, to any person obtaining a copy  
of this software and associated documentation files (the "Software"), to deal  
in the Software without restriction, including without limitation the rights  
to use, copy, modify, merge, publish, distribute, sublicense, and/or sell  
copies of the Software, and to permit persons to whom the Software is  
furnished to do so, subject to the following conditions:

The above copyright notice and this permission notice shall be included in all  
copies or substantial portions of the Software.

THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR  
IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY,  
FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE  
AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER  
LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM,  
OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN THE  
SOFTWARE.

---

## Acknowledgment

PersonaLoop was completed as part of **CSE470 – Software Development** and represents a full-stack Laravel implementation of gamified habit and wellness tracking.
