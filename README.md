## Setup

1. Clone this repo
2. Run `composer install`
3. Copy `env` to `.env` and set `app.baseURL` and database settings
4. Point your web server to the `public/` folder (not project root)
5. Run migrations if applicable: `php spark migrate`