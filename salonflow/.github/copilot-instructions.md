# SalonFlow engineering context

SalonFlow is a Laravel 12 application with Blade views, Vite, Tailwind CSS, and PHP domain logic. Work from the `salonflow` directory.

## Rules

- Preserve existing Laravel routes, controllers, actions, models, and database behavior unless the task explicitly changes backend behavior.
- Use Blade components and shared CSS tokens for new UI; do not duplicate page-level shells or arbitrary colors.
- Treat `resources/css/design-tokens.css`, `DESIGN.md`, and `resources/views/layouts/app.blade.php` as the frontend design-system source of truth.
- Use semantic HTML, keyboard-accessible controls, visible focus states, labels, and WCAG 2.2 AA contrast targets.
- Verify responsive behavior at 390px and 1280px before claiming a UI change is complete.
- Run `npm run build` and `C:\xampp\php\php.exe artisan view:cache` after frontend changes.
- Do not commit secrets, local `.env` files, generated caches, or `public/build` output unless the repository explicitly requires it.
