# Arunika Construction

Company profile portfolio built with PHP Native, Tailwind CSS, and vanilla JavaScript.

## Local development

Run `npm run dev` from the project folder to watch and rebuild Tailwind CSS. Start MAMP and open `http://localhost:8888/arunika-construction/`.

Run `npm run build` to generate minified CSS without watch mode.

## GitHub Pages

GitHub Pages does not execute PHP. The workflow in `.github/workflows/deploy-pages.yml` renders `index.php` with PHP CLI, copies the generated HTML and assets into `_site`, and deploys that static site.

The PHP source remains available for local MAMP development. Server-side PHP features will not run on the published Pages site.

Before publishing, replace the WhatsApp number in `index.php` and the contact placeholders in `includes/footer.php`.
