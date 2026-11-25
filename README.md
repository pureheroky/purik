# PURIK

PURIK is a small pixel-art tamagotchi made with Laravel. You adopt a cat, take care of it, earn coins and spend them in the shop on food, toys, soap and energy drinks.

All the pictures (the cat, its moods, the items and the icons) are pixel art that I drew myself.

## How the game works

- Every player has **one cat**. On the first visit the player gives the cat a name. The player then gets an email with the cat's name, the day it was adopted and how to take care of it. The same email is sent when an admin gives a cat to a player.
- The cat has four needs, each from 0 to 100: **satiety, happiness, energy and cleanliness**.
- The needs go down while you are away: every 10 minutes satiety drops by 2 and the other needs by 1. This is calculated when you open the game, so no cron job is needed.
- There are four care actions:

    | Action | Effect                    |
    | ------ | ------------------------- |
    | Feed   | +20 satiety               |
    | Play   | +20 happiness, -15 energy |
    | Sleep  | +30 energy, -10 satiety   |
    | Clean  | +30 cleanliness           |

- Every action gives **10 XP and 5 coins**. After an action the cat rests for 60 seconds. If the cat does not need an action (the need is already 100), the action is refused and gives nothing.
- A level needs `level * 50` XP. Every new level gives a bonus of 50 coins.
- The **leaderboard** shows the ten cats with the highest level (and the most XP when the level is the same). It is public, so new visitors can see that people really play. The list is cached for 10 minutes, so the database is not asked on every visit.
- Every cat has a **public page** with its mood, level and current needs, so a player can share a link to their cat. The leaderboard links to these pages. Only the owner's name is shown there, never their email.
- The cat's picture shows its mood. It depends on its lowest need: below 30 the cat is hungry, sad, tired or dirty; at 70 or more it is happy; otherwise it is normal.
- In the **shop** the player buys items with coins. Guests can open the shop too and see what is sold before they sign up, but buying needs an account. Bought items go to the **inventory**. Every item raises one need, for example an apple gives +15 satiety. Items can be used from the inventory page or right on the game page.
- An **admin** can manage the shop: add new items, look at them, change them and delete them. Every item can get a picture: the admin uploads a PNG, JPG, GIF or WEBP file (up to 1 MB). When the picture is replaced or the item is deleted, the old uploaded file is deleted too.
- An admin can also manage the players: see their cat and items, give them coins, make them admins, add new accounts and delete accounts. An admin cannot delete their own account or take away their own admin rights from the admin area, so the game never loses its last admin by accident.
- An admin can manage the cats too: rename a cat with a rude name, refill its needs, give a cat to a player who has none, or delete a cat so its owner can adopt a new one. Before showing or changing a cat, the decay is applied first, so the admin always sees and sets the real current needs.

## Pages

| URL                                                               | Page                                                                           | Who                   |
| ----------------------------------------------------------------- | ------------------------------------------------------------------------------ | --------------------- |
| `/`                                                               | Welcome page about the game with the shop items and the number of adopted cats | everyone              |
| `/login`, `/register`                                             | Log in and sign up                                                             | guests                |
| `/pet/create`                                                     | Name your new cat                                                              | players without a cat |
| `/game`                                                           | The cat, its needs, care actions and the items you own                         | players               |
| `/shop`                                                           | All items for sale. Guests can look, players can buy                           | everyone              |
| `/leaderboard`                                                    | The ten cats with the highest level and their owners                           | everyone              |
| `/pets/{id}`                                                      | Public page of a cat: its mood, level, needs and owner                         | everyone              |
| `/inventory`                                                      | Use your items on the cat                                                      | players               |
| `/admin/items`                                                    | List of shop items (with create, show, edit and delete)                        | admin only            |
| `/admin/users`                                                    | Players with their cats and items (with create, show, edit and delete)         | admin only            |
| `/admin/pets`                                                     | All cats with their owners (with create, show, edit and delete)                | admin only            |
| `/settings/profile`, `/settings/security`, `/settings/appearance` | Account settings, password and light/dark theme                                | players               |

## Performance

- The **welcome page** is the page every visitor opens first, so its data (the shop items and the number of adopted cats) is cached. The cache is cleared when an item is added, changed or deleted, or when a cat is adopted or deleted, so the page is never out of date. Care actions do not clear it, because they do not change anything on the welcome page.
- The **leaderboard** is cached for 10 minutes. It changes after almost every care action, so clearing it every time would make the cache useless.
- **No N+1 queries.** Every list loads its relations with `with()` (cats with their owners, players with their cats, inventories with their items). Lazy loading is turned off outside production with `Model::preventLazyLoading()`, so a forgotten `with()` throws an error in development and in the tests instead of quietly making the app slower.

## Database

![Database diagram](database/schema.png)

- **users**: the players. `coins` is the player's money and `is_admin` marks the admins who can open the admin area (items, players and cats).
- **pets**: the cats. `user_id` is unique, so every user has at most one cat (users 1-1 pets).
- **items**: everything that is sold in the shop. `effect_stat` is the need the item raises and `effect_value` is by how much.
- **inventory_items**: which items a user has and how many (`quantity`). A user has many inventory rows and an item can be in many inventories (users 1-N inventory_items, items 1-N inventory_items). The pair `user_id` + `item_id` is unique, so buying the same item again only raises the quantity.

## Built with

- Laravel 13 (PHP) and the Laravel React starter kit
- Inertia.js with React and TypeScript
- Tailwind CSS
- Laravel Fortify for login and registration
- SQLite
- Pest for the tests

## Installation

You need PHP 8.4 or newer, Composer and Node.js 22 or newer.

```bash
git clone https://github.com/pureheroky/purik.git
cd purik
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan storage:link
php artisan migrate:fresh --seed
npm run build
php artisan serve
```

Then open http://localhost:8000.

`migrate:fresh --seed` creates the SQLite database (on the first run Laravel asks whether to create `database/database.sqlite`, answer yes), the shop items, an admin and five players with their cats.

| Email             | Password | Role                                                |
| ----------------- | -------- | --------------------------------------------------- |
| admin@example.com | password | admin, already has a cat named Purik and some items |

Emails are not really sent: with `MAIL_MAILER=log` from `.env.example` they are written to `storage/logs/laravel.log`.

`php artisan storage:link` is needed for the item pictures that the admin uploads. Without it they are saved but not shown.

For development, `composer run dev` starts the Laravel server and Vite together.

## Tests

```bash
php artisan test
```

## Where to find things

| What                                                 | Where                                                                                                                                                                                                                                                  |
| ---------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------ |
| Routes                                               | `routes/web.php`, `routes/settings.php`                                                                                                                                                                                                                |
| Controllers                                          | `app/Http/Controllers` (`HomeController`, `PetController`, `ShopController`, `InventoryController`, `LeaderboardController`, `PetProfileController`), admin area in `app/Http/Controllers/Admin` (`ItemController`, `UserController`, `PetController`) |
| Game rules (decay, actions, XP, buying, using items) | `app/Services`                                                                                                                                                                                                                                         |
| Models                                               | `app/Models`                                                                                                                                                                                                                                           |
| Migrations, factories, seeders                       | `database/`                                                                                                                                                                                                                                            |
| Tests                                                | `tests/Feature`                                                                                                                                                                                                                                        |
| Who can do what                                      | `app/Providers/AppServiceProvider.php` (`access-admin` and `delete-user` gates)                                                                                                                                                                        |
| Emails                                               | `app/Notifications` (`PetAdopted`, the email about a new cat)                                                                                                                                                                                          |
| Pages                                                | `resources/js/pages`                                                                                                                                                                                                                                   |
| Game components (stats, actions, cat)                | `resources/js/components/game`                                                                                                                                                                                                                         |
| Layout with the sidebar                              | `resources/js/layouts/app-layout.tsx`, `resources/js/components/app-sidebar.tsx`                                                                                                                                                                       |
| Pictures                                             | `public/images` (drawn by me), `storage/app/public/items` (uploaded by the admin)                                                                                                                                                                      |
