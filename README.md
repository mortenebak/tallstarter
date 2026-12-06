# Tallstarter - A Laravel Livewire Starter Kit

[![Latest Version on Packagist](https://img.shields.io/packagist/v/mortenebak/tallstarter.svg?style=flat-square)](https://packagist.org/packages/mortenebak/tallstarter)
[![Project Status: Active – The project has reached a stable, usable state and is being actively developed.](https://www.repostatus.org/badges/latest/active.svg)](https://www.repostatus.org/#active)
![GitHub last commit](https://img.shields.io/github/last-commit/mortenebak/tallstarter)
![GitHub Sponsors](https://img.shields.io/github/sponsors/mortenebak)
<a href="https://herd.laravel.com/new?starter-kit=mortenebak/tallstarter"><img src="https://img.shields.io/badge/Install%20with%20Herd-f55247?logo=laravel&logoColor=white"></a>

This Starter kit contains my starting point when developing a new Laravel project. Its based on the official Livewire Starter kit, and includes the following features:
- ✅ **User Management**, 
- ✅ **Role Management**,
- ✅ **Permissions Management**,
- ✅ **Two-Factor Authentication (2FA)**
- ✅ **Teams** - Collaborative team management (configurable)
- ✅ **Social Login** (Google, Facebook, Twitter/X)
- ✅ **Localization** options
- ✅ Separate **Dashboard for Super Admins**
- ✅ Updated for Laravel 13 **and** Livewire 4


### Admin dashboard view:
![alt text](docs/backend.png "Backend View")
### Supporting multiple languages:
![alt text](docs/locale.png "Localization View")


## TALL stack
It uses the TALL stack, which stands for:
-   [Tailwind CSS](https://tailwindcss.com)
-   [Alpine.js](https://alpinejs.dev)
-   [Laravel](https://laravel.com)
-   [Laravel Livewire](https://livewire.laravel.com) using the components.

## Further it includes:
Among other things, it also includes:
-   [Flux UI](https://fluxui.dev) for flexible UI components (free version)
-   [Laravel Pint](https://github.com/laravel/pint) for code style fixes
-   [PestPHP](https://pestphp.com) for testing
-   [missing-livewire-assertions](https://github.com/christophrumpel/missing-livewire-assertions) for extra testing of Livewire components by [Christoph Rumpel](https://github.com/christophrumpel)
-   [SweetAlert2](https://sweetalert2.github.io) toasts through the `ShowsAlerts` trait (`$this->alert()` and `$this->flash()`)
-   [Spatie Roles & Permissions](https://spatie.be/docs/laravel-permission/v8/introduction) for user roles and permissions
-   [Google2FA](https://github.com/antonioribeiro/google2fa) for Two-Factor Authentication (TOTP)
-   [Strict Eloquent Models](https://planetscale.com/blog/laravels-safety-mechanisms) for safety
-   [Laravel Debugbar](https://github.com/barryvdh/laravel-debugbar) for debugging
-   [Laravel IDE helper](https://github.com/barryvdh/laravel-ide-helper) for IDE support

## Upcoming features
I'm considering adding the following features, depending on my clients' most common requirements:
-   [Wire Elements / Modals](https://github.com/wire-elements/modal) for modals (still deciding - for now I'm using Flux UI for this)
-   [Laravel Cashier](https://laravel.com/docs/10.x/billing) for Stripe integration

# Requirements

- PHP 8.4 or higher (8.4 or 8.5)
- [Composer](https://getcomposer.org)
- Node.js 22+ and npm

# Installation

![alt text](docs/bash-install.png "Installation using the CLI")

```bash
laravel new my-project --using=mortenebak/tallstarter
```

You could also just use this repository as a starting point for your own project by clicking use template. If installing manually, these are the steps to install:

## 1. Install dependencies

```bash
composer install
npm install
npm run build # or npm run dev
```

## 2. Configure environment

Setup your `.env` file and run the migrations.

```bash
cp .env.example .env
php artisan key:generate
php artisan storage:link
```

## 3. Migration

```bash
php artisan migrate
```

## 4. Seeding

```bash
php artisan db:seed
```

## 5. Creating the first Super Admin user

```bash
php artisan app:create-super-admin
```

## 6. Set default timezone if different from UTC

```php
// config/app.php
return [
    // ...

    'timezone' => 'Europe/Copenhagen' // Default: UTC

    // ...
];
```

# Features

## Users, Roles & Permissions

This starter kit includes a complete admin system at `/admin` for managing users, roles, and permissions, built on [Spatie Roles & Permissions](https://spatie.be/docs/laravel-permission).

Key features:
- User, role, and permission CRUD in a separate admin dashboard
- Seeded default permissions and a Super Admin role
- `php artisan app:create-super-admin` command for creating the first admin
- User impersonation (gated by the `impersonate` permission)

For detailed information, see [Users, Roles & Permissions Documentation](docs/USERS_ROLES_PERMISSIONS.md).

## Two-Factor Authentication

This starter kit includes built-in support for Two-Factor Authentication (2FA) using TOTP (Time-based One-Time Passwords), compatible with apps like Google Authenticator, Authy, and 1Password.

Key features:
- QR code generation for easy setup
- Recovery codes for account recovery
- Seamless integration with the authentication flow
- User-friendly interface

For detailed information, see [Two-Factor Authentication Documentation](docs/TWO_FACTOR_AUTHENTICATION.md).

## Teams

This starter kit includes comprehensive teams functionality that allows users to create, manage, and collaborate within teams. Teams can be enabled or disabled via configuration, making it suitable for both single-user and multi-team applications.

Key features:
- Team creation and management
- Role-based access (Admin/Member)
- Email invitations with secure tokens
- Team switching
- Member and role management
- Configurable feature (enable/disable via config)

For detailed information, see [Teams Documentation](docs/TEAMS.md).
## Social Login

This starter kit includes support for social authentication using Laravel Socialite. Users can sign in or register using their Google, Facebook, or Twitter/X accounts.

Key features:
- OAuth 2.0 support for Google and Facebook
- OAuth 1.0a support for Twitter/X
- Automatic account creation for new social login users
- Random password generation for social accounts
- Email verification automatically set

For detailed setup instructions, see [Social Login Documentation](docs/SOCIAL_LOGIN.md).

# Developing

## Check for code style issues

```bash
composer review
```

This command will run, in order:

-   Laravel/Pint
-   PHPStan
-   Rector (dry-run)
-   PestPHP

Ensuring that your code is up to standard and tested.

# Troubleshooting

## "Unable to locate file in Vite manifest"

The frontend assets haven't been built yet. Run:

```bash
npm run build # or npm run dev
```

## Storage permission errors

If you see errors writing to logs or cache, make sure the `storage` and `bootstrap/cache` directories are writable by your web server user, and that the storage symlink exists:

```bash
php artisan storage:link
```

## "Database file does not exist" (SQLite)

The default `.env` uses SQLite. Create the database file and run the migrations:

```bash
touch database/database.sqlite
php artisan migrate
```

# Contributing

Feel free to contribute to this project by submitting a pull request. See the [Contributing Guide](CONTRIBUTING.md) for local setup, the `composer review` workflow, and PR conventions. Here's a great resource on how to [contribute to open source projects](https://github.com/firstcontributions/first-contributions?tab=readme-ov-file).

# Credits

I'd like to thank all the people who have contributed to the packages used in this project.
Especially [Spatie](https://spatie.be) for their great packages, Livewire and Alpinejs for their awesome framework and the Laravel community for their great work. And of course [Laravel](https://laravel.com) for their awesome framework, and their [Livewire Starter Kit](https://github.com/laravel/livewire-starter-kit), which this kit is based on.

### Contributors
Take a look at the [contributors](https://github.com/mortenebak/tallstarter/graphs/contributors) who have helped make this project better. Many thanks!

# Donate

If you like this project, please consider [donating to support it](https://github.com/sponsors/mortenebak).

Thanks to:
- [Grazulex](https://github.com/Grazulex)
