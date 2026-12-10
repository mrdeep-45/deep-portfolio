# Deep Rana Portfolio (Laravel)

One-page portfolio with: short introduction, services, skills, 5 projects,
testimonials and a working contact form (saved to the database and emailed).
Built for Laravel 12 (Tailwind CSS v4 and Vite come with it).

## Requirements
PHP 8.2+, Composer, Node 18+ and npm.

## Step-by-step setup

1. Create a fresh Laravel app:
   composer create-project laravel/laravel deep-portfolio
   cd deep-portfolio

2. Copy every file from this folder into the project root, overwriting
   routes/web.php and resources/css/app.css and resources/js/app.js.
   (New files: config/portfolio.php, controllers, model, mail, migration, views.)

3. Open .env and set:
   APP_NAME="Deep Rana"
   PORTFOLIO_EMAIL=deeprana2150@gmail.com
   MAIL_MAILER=log          # emails are written to storage/logs while testing
   (Laravel 12 uses SQLite by default, so no database setup is needed locally.)

4. Create the enquiries table:
   php artisan migrate

5. Install and run:
   npm install
   npm run dev
   php artisan serve
   Open http://127.0.0.1:8000

6. Edit your content in config/portfolio.php (name, intro, services, skills,
   projects, testimonials, contact details). No other file needs changing.

7. Add project screenshots (optional): put images in public/images/projects/
   and set 'image' => 'images/projects/yourfile.jpg' for that project.

## Before going live
- Replace the sample testimonials with real ones and remove 'sample' => true.
  Samples are hidden automatically when APP_ENV=production, and the whole
  section disappears if there are none.
- Check each project's 'modules' list matches what was actually built.
- Production .env: APP_ENV=production, APP_DEBUG=false, real APP_URL,
  MySQL DB_* values, and SMTP MAIL_* values (Gmail app password, Brevo, etc.).
- Build and cache:
   npm run build
   php artisan migrate --force
   php artisan optimize
- Point the web server document root to the public/ folder, and enable HTTPS.

## Reading enquiries
Enquiries arrive by email and are stored in the `inquiries` table. To view them:
   php artisan tinker
   >>> App\Models\Inquiry::latest()->get(['name','email','message']);

## Deploying free on Render (Docker)
Files added for this: Dockerfile, docker/start.sh, .dockerignore and
app/Providers/AppServiceProvider.php (forces https in production).
See the chat guide for the full click-by-click steps. Environment variables:
   APP_NAME="Deep Rana"
   APP_ENV=production
   APP_DEBUG=false
   APP_KEY=<output of: php artisan key:generate --show>
   APP_URL=https://your-service.onrender.com
   LOG_CHANNEL=stderr
   DB_CONNECTION=pgsql
   DB_URL=<Internal Database URL from Render Postgres>
   SESSION_DRIVER=database
   MAIL_MAILER=log
   PORTFOLIO_EMAIL=deeprana2150@gmail.com
