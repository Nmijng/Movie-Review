<div align="center">

# 🎬 MovieReview — Web Application & Community Platform

**COMP1841 — Web Programming Coursework**

[![PHP](https://img.shields.io/badge/PHP-8.0%2B-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net/)
[![MySQL](https://img.shields.io/badge/MySQL-MariaDB%20(3NF)-4479A1?style=for-the-badge&logo=mysql&logoColor=white)](https://www.mysql.com/)
[![PDO](https://img.shields.io/badge/Database-PDO%20Prepared%20Statements-005571?style=for-the-badge)](#database-schema)
[![XAMPP](https://img.shields.io/badge/Environment-XAMPP%20Compatible-FB7A24?style=for-the-badge&logo=xampp&logoColor=white)](https://www.apachefriends.org/)
[![Live Demo](https://img.shields.io/badge/Live%20Demo-GitHub%20Pages-E11D48?style=for-the-badge&logo=githubpages&logoColor=white)](https://nmijng.github.io/Movie-Review/)

🌐 **[Open Live Interactive Preview (GitHub Pages)](https://nmijng.github.io/Movie-Review/)** *(Static frontend preview of UI, movie catalog, cast profiles & community reviews)*

> **Demo login:** GitHub Pages cannot execute PHP/MySQL. Use `admin` / `admin123` or `player` / `player123`, or register a temporary account that is stored only in the browser.

*A full-stack PHP & MySQL movie review, discovery, and community moderation platform with hybrid AI/rule-based content triage, zero-dependency SMTP mailing, and a normalized 3NF relational database.*

</div>

---

## 📋 Table of Contents

- [Overview](#-overview)
- [Key Features](#-key-features)
- [Project Structure](#-project-structure)
- [Database Schema](#-database-schema)
- [Installation & Local Setup](#-installation--local-setup)
- [SMTP Mail Configuration](#-smtp-mail-configuration)
- [Testing](#-testing)
- [Weekly Lab Exercises](#-weekly-lab-exercises)

---

## 🌟 Overview

**MovieReview** is a dynamic web application built with **PHP 8+**, **MySQL (PDO)**, **HTML5/CSS3**, and **vanilla JavaScript**. Users can browse an extensive catalog of films and series, explore curated discovery hubs and actor filmographies, manage personal Favorites and Watchlists, write reviews, engage in threaded review comments, and submit contact inquiries.

Administrators have access to a dedicated management suite for movie CRUD, 3-tier review & comment moderation, and a contact inbox with direct email notifications.

---

## ✨ Key Features

### 🎭 User & Discovery Experience
- **Home Showcase & Hero Carousel**: Featured movies, hero showcase, and latest accepted community reviews (`index.php?action=home`).
- **Movie Catalog & Filtering**: Browse, search, and filter movies (`index.php?action=movies`).
- **Discover Hubs**: Curated collections and genre-based discovery (`index.php?action=discover`).
- **Actors Directory & Profiles**: Browse actors (`index.php?action=actors`) and view individual actor filmographies (`index.php?action=actor`).
- **Movie Detail Pages**: Full movie metadata, cast, ratings, community reviews, and nested comments (`index.php?action=detail`).

### 👤 Account & Community Interaction
- **Authentication & Role-Based Access**: Secure registration, login, and session management (`AuthController`).
- **Personal Dashboard (`index.php?action=account`)**:
  - Edit biography and favorite genres (`user_favorite_genres`).
  - Manage **Favorites** (`toggleFavorite`) and **Watchlist** (`toggleWatchlist`).
  - View **Contact Request Notifications** and mark them as read (`markNotificationsRead`).
- **Reviews & Social Engagement**:
  - Submit movie reviews (`index.php?action=review`).
  - Like reviews (`toggleReviewLike`) and post comments on reviews (`addReviewComment`).
- **Cookie Consent**: Persistent user cookie consent preferences (`cookie_controller.php`, `saveCookieConsent`).

### 🛡️ Hybrid Content Moderation (`ModerationService`)
A 3-tier moderation pipeline (`Approved` / `Pending` / `Rejected`) for user-submitted reviews and comments:
1. **Stage 1 — Fast Deterministic Filter**: Regex and keyword blocklist for instant rejection of clear policy violations.
2. **Stage 2A — Context-Aware AI Moderation**: Gemini API integration for nuanced toxicity scoring.
3. **Stage 2B — Offline Heuristic Fallback**: Graceful local NLP & sentiment analyzer when external APIs are unavailable.

- Thresholds: `< 0.35` → Auto-Approved | `0.35 – 0.69` → Pending Admin Review | `>= 0.70` → Auto-Rejected.

### 🛠️ Admin Management Suite
- **Movie Management**: Add (`add`), edit (`edit`), delete (`delete`), and list (`list`) movies with poster/cover uploads (`uploads/`).
- **Moderation Queue (`manageReviews`)**: Accept, reject, or delete submitted reviews and review comments (`acceptReview`, `rejectReview`, `deleteSubmittedReview`, `approveComment`, `rejectComment`, `deleteReviewComment`).
- **Contact Inbox (`messages`)**: View and manage incoming user messages from the Contact Us page.
- **Zero-Dependency SMTP Mailer (`MailService`)**: Built-in PHP socket SMTP client supporting Gmail STARTTLS (port 587) & SSL (port 465) with UTF-8 HTML + plain-text multipart emails.

---

## 📁 Project Structure

```text
coursework/
├── index.php                        # Front controller & action router
├── movie_reviews_db.sql             # Full 3NF MySQL database schema & seed data
├── config/
│   ├── db.php                       # PDO database connection (MySQL utf8mb4)
│   └── mail.php                     # Mail configuration helper (reads mail.local.php)
├── controllers/
│   ├── auth_controller.php          # Authentication, session & role checks
│   ├── cookie_controller.php        # Cookie consent persistence
│   ├── game_controller.php          # Catalog, discover, actors, favorites, watchlist, profile
│   └── movie_controller.php         # Movie CRUD, reviews, comments, moderation & contact
├── services/
│   ├── MailService.php              # Zero-dependency SMTP mailer (STARTTLS / SSL)
│   └── ModerationService.php        # 3-tier hybrid AI + regex + heuristic moderation engine
├── templates/                       # Modular PHP view templates (header, footer, pages, cards)
├── assets/                          # CSS stylesheets & client-side JavaScript
├── uploads/                         # Movie posters & cast media assets
├── test_moderation_engine.php       # Unit tests for ModerationService
├── test_integration_moderation.php  # Integration tests for moderation workflow
├── testing-section.md               # Testing documentation
└── week lab/                        # Weekly COMP1841 lab exercises (week4, week5, week6, week8, week9)
```

---

## 🗄️ Database Schema

The database (`movie_reviews_db`) is normalized to **Third Normal Form (3NF)** and includes **14 tables**:

| Table | Purpose |
| :--- | :--- |
| `users` | Registered user accounts, hashed credentials, and roles |
| `user_profiles` | Extended user profile data (biography, metadata) |
| `user_favorite_genres` | Junction table linking users to preferred genres |
| `movies` | Core catalog of movies/series, metadata, and media paths |
| `genres` | Normalized genre lookup table |
| `movie_genres` | Many-to-many relationship between movies and genres |
| `movie_favorites` | User-saved favorite movies |
| `movie_watchlist` | User watchlist items |
| `submitted_reviews` | User reviews with ratings and moderation status |
| `review_likes` | Likes on submitted reviews |
| `review_comments` | Comments on reviews with moderation support |
| `contact_messages` | Contact form submissions and admin reply notifications |
| `cookie_consents` | Stored user cookie consent records |
| `app_settings` | Application-level configuration key/value pairs |

---

## 🚀 Installation & Local Setup

### Prerequisites
- **XAMPP** (Apache + MySQL/MariaDB + PHP 8.0+)
- **Git**

### Setup Steps

1. **Clone the repository** into your XAMPP `htdocs` directory:
   ```bash
   cd C:\xampp\htdocs\COMP1841
   git clone https://github.com/Nmijng/Movie-Review.git coursework
   ```

2. **Start Apache & MySQL** in the XAMPP Control Panel.

3. **Create & Import the Database**:
   - Open **phpMyAdmin** (`http://localhost/phpmyadmin`).
   - Create a database named `movie_reviews_db` (collation `utf8mb4_unicode_ci`).
   - Import [`movie_reviews_db.sql`](movie_reviews_db.sql) into `movie_reviews_db`.

4. **Verify Database Configuration** in [`config/db.php`](config/db.php):
   ```php
   $host = 'localhost';
   $db   = 'movie_reviews_db';
   $user = 'root';
   $pass = ''; // Default XAMPP MySQL password
   ```

5. **Run the Application**:
   Open your browser and navigate to:
   ```text
   http://localhost/COMP1841/coursework/index.php
   ```

---

## 📧 SMTP Mail Configuration

Real SMTP credentials are excluded from version control via `.gitignore` (`config/mail.local.php`).
To enable email notifications for the Contact form:

1. Create `config/mail.local.php` (or configure it via the Admin panel):
   ```php
   <?php
   return [
       'enabled'         => true,
       'smtp_host'       => 'smtp.gmail.com',
       'smtp_port'       => 587,
       'smtp_encryption' => 'tls',
       'smtp_username'   => 'your-email@gmail.com',
       'smtp_password'   => 'your-16-char-app-password',
       'from_name'       => 'MovieReview',
       'admin_email'     => 'admin@example.com',
   ];
   ```
2. `MailService` will automatically pick up `config/mail.local.php` via `getMailConfig()`.

---

## 🧪 Testing

Run the included PHP test scripts via CLI to verify the moderation engine and integration flow:

```bash
php test_moderation_engine.php
php test_integration_moderation.php
```

Additional testing notes are available in [`testing-section.md`](testing-section.md).

---

## 📚 Weekly Lab Exercises

The [`week lab/`](week%20lab/) directory contains progressive COMP1841 lab exercises covering PHP fundamentals, MySQL PDO integration, templating, CRUD operations, and authentication:

- `week4/` — PHP & MySQL basics, image/joke listings
- `week5/` — Modular templates, database connection & joke CRUD
- `week6/` — Edit/delete flows & structured SQL schemas
- `week8/` — Reusable `DatabaseFunctions.php` helper layer
- `week9/` — User authentication (`login.php`, `register.php`, `logout.php`), authors & contact form
