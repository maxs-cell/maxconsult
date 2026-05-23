# Grace Community Church — Website

A modern, lightweight church website built with **plain HTML5, CSS3, vanilla JS, and PHP** (forms only). No frameworks.

## Structure

```
church-website/
├── index.html          # Home
├── about.html
├── sermons.html
├── events.html
├── giving.html
├── ministries.html
├── contact.html
├── css/style.css       # All styles (organized by section)
├── js/main.js          # All interactivity (sticky nav, reveals, 3D tilt, FAQ…)
├── php/
│   ├── contact-form.php    # Contact + newsletter handler
│   └── prayer-request.php  # Prayer request handler
└── images/             # Drop your images here
```

## Run locally

The HTML pages open directly in a browser. To test PHP forms you need a PHP server:

```bash
cd church-website
php -S localhost:8000
```

Then open http://localhost:8000

## Customize

- **Colors / fonts**: edit CSS variables at the top of `css/style.css`.
- **Content**: every page is plain HTML — edit text, links, and image paths directly.
- **Forms**: change `$to_email` at the top of each PHP file to your address.
- **Images**: replace `[ Placeholder ]` blocks with `<img src="images/your.jpg" alt="...">`.

## Features

- Cinematic hero with floating animated orbs
- Glassmorphism cards, animated gradients, glowing buttons
- 3D tilt on hover, scroll-reveal animations, parallax
- Sticky animated header, mobile hamburger nav
- FAQ accordion, giving amount buttons
- PHP forms with sanitization, validation, and honeypot anti-spam
- Fully responsive (mobile-first), accessible, SEO-friendly
