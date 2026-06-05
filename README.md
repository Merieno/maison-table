# Maison Table — Restaurant Website

A premium restaurant website and reservation platform built as a full-stack PHP & MySQL web project.

## Project Overview

Maison Table is a modern, full-stack restaurant website with a public-facing site
and a complete admin panel for running it. Every business detail is config-driven,
so the project doubles as a reusable template for any restaurant.

## Pages

**Public site**

* **Home** — animated hero, scrolling marquee, featured dishes, events, gallery preview
* **About** — story, stats, and team section
* **Menu** — full menu pulled from the database, grouped by category
* **Gallery** — photo grid managed from the admin panel
* **Events** — upcoming and past events
* **Reservations** — booking form that saves to the database
* **Contact** — contact form + location, hours, and map link

**Admin panel** (`/admin`)

* **Login** — session-based, hashed passwords
* **Dashboard** — live stats: upcoming bookings, pending, menu items, unread messages
* **Menu** — add / edit / delete dishes, with featured + availability toggles
* **Reservations** — manage bookings with a status workflow (pending → confirmed → seated → cancelled)
* **Gallery** — upload and delete photos
* **Events** — create / edit / publish events
* **Messages** — inbox for contact-form submissions (read / unread / delete)
* **Customers** — guest list auto-built from reservation history
* **Settings** — change admin password

## Features

* Database-driven content (menu, events, gallery) — update everything without touching code
* Online reservation and contact systems that write straight to MySQL
* Central business config (`config/site.php`) — name, hours, contact, and socials in one place
* Animated, atmospheric homepage (layered gradient hero, scroll + cursor parallax, marquee, pull-quote)
* Secure admin area with PDO prepared statements and password hashing
* Fully responsive, with graceful fallbacks so missing images or empty data never break the layout
* Honors `prefers-reduced-motion` for accessibility
* No frameworks, no build step — pure PHP, MySQL, CSS, and JavaScript

## Live Preview



## Built With

* HTML5
* CSS3
* JavaScript
* PHP
* MySQL

## Developer

Oguname Terence Merieno
Founder — Merieno Web Developer.

## Contact

Email: [mhe.terrence@gmail.com]
GitHub: https://github.com/Merieno
Portfolio: https://merieno.github.io
Behance: https://www.behance.net/Merieno