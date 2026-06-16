<div align="center">
  <br>
  <img src="https://raw.githubusercontent.com/omaadonyo/ma-fitness/main/public/favicon.ico" alt="MA-Fitness" width="80">
  <h1>MA-Fitness Gym</h1>
  <p><strong>AI-Powered Fitness Platform</strong></p>
  <p>
    <a href="#features">Features</a> ·
    <a href="#tech-stack">Tech Stack</a> ·
    <a href="#getting-started">Getting Started</a> ·
    <a href="#routes">Routes</a> ·
    <a href="#screenshots">Screenshots</a>
  </p>
  <br>
</div>

MA-Fitness is a production-ready, dark-themed fitness SaaS platform built with **Laravel 13**, **Livewire 4**, **Alpine.js**, and **Tailwind CSS 4**. It features AI-powered training plans, a class booking system, CMS admin panel, and a modern glass-morphism UI.

---

## Features

### Marketing Pages
- **Home** — Full-screen hero with Ken Burns slider, facility gallery with lightbox, testimonials, pricing preview, CTA sections
- **Services** — Service cards with CMS-backed content blocks
- **How It Works** — 4-step timeline with FAQ accordion
- **Pricing** — Monthly/yearly toggle, pricing cards, feature comparison table
- **Classes** — Weekly class schedule with day selector and no-registration booking modal

### Admin CMS
- Manage Content Sections, Testimonials, Pricing Plans, FAQs, and Services via Livewire CRUD

### UI Highlights
- Dark theme throughout (glass-morphism cards, gradients, glow effects)
- Ken Burns hero slider (crossfade + zoom)
- Gallery lightbox with keyboard nav (← → ESC)
- Responsive slide-in mobile menu
- SEO meta tags + JSON-LD Schema.org
- WCAG accessible, smooth Alpine.js animations

---

## Tech Stack

| Layer | Technology |
|-------|-----------|
| **Framework** | Laravel 13 |
| **Frontend** | Livewire 4, Alpine.js, Tailwind CSS 4 |
| **Auth** | Laravel Passkeys + Flux UI Starter Kit |
| **Database** | SQLite (dev) / MySQL (prod) |
| **Testing** | Pest PHP |
| **Build** | Vite, Tailwind CSS v4 |

---

## Getting Started

### Prerequisites
- PHP 8.4+
- Composer
- Node.js 20+
- SQLite (dev) or MySQL (prod)

### Installation

```bash
# Clone the repository
git clone https://github.com/omaadonyo/ma-fitness.git
cd ma-fitness

# Install PHP dependencies
composer install

# Install Node.js dependencies
npm install

# Environment setup
cp .env.example .env
php artisan key:generate

# Database (SQLite)
touch database/database.sqlite
php artisan migrate:fresh --seed

# Build frontend assets
npm run build

# Start dev server
php artisan serve
```

Open `http://127.0.0.1:8000` in your browser.

---

## Routes

### Marketing (Public)
| Route | Name | Description |
|-------|------|-------------|
| `/` | `home` | Home page with hero, gallery, pricing, testimonials |
| `/services` | `services` | Services overview |
| `/classes` | `classes` | Class schedule & booking |
| `/how-it-works` | `how-it-works` | Step-by-step journey |
| `/pricing` | `pricing` | Plans & pricing |

### Admin (Authenticated)
| Route | Description |
|-------|-------------|
| `/dashboard` | User dashboard |
| `/admin/content-sections` | Manage content sections |
| `/admin/testimonials` | Manage testimonials |
| `/admin/pricing-plans` | Manage pricing plans |
| `/admin/faqs` | Manage FAQs |
| `/admin/services` | Manage services |

---

## Project Structure

```
├── app/
│   ├── Livewire/
│   │   ├── Admin/          # CRUD admin components
│   │   ├── Components/     # Reusable UI components
│   │   └── Pages/          # Page-level components
│   └── Models/             # ContentSection, Service, etc.
├── resources/
│   ├── css/app.css         # Tailwind v4 + custom utilities
│   └── views/
│       ├── layouts/        # Marketing layout, header, footer
│       └── livewire/       # Component & page views
├── routes/web.php          # All web routes
└── tests/                  # Pest tests
```

---

## Testing

```bash
# Run all tests
php vendor/bin/pest

# Run Pint (code style)
php vendor/bin/pint --test
```

---

## License

MIT &copy; [omaadonyo](https://github.com/omaadonyo)
