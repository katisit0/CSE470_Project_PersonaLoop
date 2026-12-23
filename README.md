# PersonaLoop

[![CI](https://github.com/katisit0/CSE470_Project_PersonaLoop/actions/workflows/ci.yml/badge.svg)](https://github.com/katisit0/CSE470_Project_PersonaLoop/actions/workflows/ci.yml)

A habit tracker and journal that plays like a small game. Each day you pick the persona that matches your mood, complete two small quests, write a few lines, and earn XP, bond points and achievements.

Built with Laravel 12, Blade, Tailwind CSS and Alpine.js as a course project for CSE470 at BRAC University.

![Dashboard with today's persona, quests, journal and insight](docs/dashboard.png)

| Choosing a persona | Profile and achievements | Admin panel |
|---|---|---|
| ![Five persona cards](docs/personas.png) | ![Progress, personas and achievements](docs/profile.png) | ![Quest list in the admin panel](docs/admin.png) |

## Features

- **Daily persona:** choose one of five personas, once a day. Each day in a row adds bonus XP.
- **Quests:** two random quests a day that fit the chosen persona. Completing them earns bond points, which level that persona up (10 levels).
- **Journal:** one private entry a day, worth 15 XP.
- **Achievements:** unlocked by XP, streaks, journals, quests and persona levels.
- **Insight of the day** on the dashboard.
- **Admin panel:** manage personas, quests, insights, achievements and users. Only admins can open it.
- **Accounts:** sign-up, login, password reset and profile settings.

## Run it

You need PHP 8.2+ with the SQLite extension, Composer, and Node.js 20+.

```bash
git clone https://github.com/katisit0/CSE470_Project_PersonaLoop.git
cd CSE470_Project_PersonaLoop

composer install
npm install
npm run build

cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

If `migrate` asks whether to create the SQLite database, answer yes. Then open http://localhost:8000 and log in with one of the sample accounts:

| Account | Email | Password |
|---|---|---|
| User with a 5-day streak | `demo@example.com` | `password` |
| Admin | `admin@example.com` | `password` |

The app uses SQLite by default. For MySQL, change the `DB_` settings in `.env`. While working on the frontend, use `composer run dev` to reload on every change.

## How it is organized

The game rules live in four small services, so controllers only handle requests:

| Service | What it does |
|---|---|
| [`DailyPersonaService`](app/Services/DailyPersonaService.php) | Records today's persona, updates the streak and awards XP |
| [`DailyQuestService`](app/Services/DailyQuestService.php) | Picks today's quests and completes them |
| [`BondService`](app/Services/BondService.php) | Adds bond points and levels personas up |
| [`AchievementService`](app/Services/AchievementService.php) | Unlocks achievements once their target is reached |

## Tests

```bash
php artisan test
```

The 48 tests cover the game rules (streaks, levels, daily limits, achievements), privacy between users, the admin panel, accounts and the sample data. They also run on GitHub for every push.

## License

[MIT](LICENSE)
