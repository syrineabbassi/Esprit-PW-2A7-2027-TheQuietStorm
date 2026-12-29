# The Quiet Storm

**Mental health and addiction awareness platform**

*Un esprit plus sain, un avenir plus lumineux.*

![PHP](https://img.shields.io/badge/PHP-8.x-777BB4?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-PDO-4479A1?logo=mysql&logoColor=white)
![HTML5](https://img.shields.io/badge/HTML5-E34F26?logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-1572B6?logo=css3&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?logo=javascript&logoColor=black)
![License](https://img.shields.io/badge/License-MIT-green)

---

## Table of Contents

1. [Overview](#overview)
2. [Problem Statement and Objectives](#problem-statement-and-objectives)
3. [Features](#features)
4. [Tech Stack](#tech-stack)
5. [Architecture](#architecture)
6. [Database](#database)
7. [Getting Started](#getting-started)
8. [Team and Responsibilities](#team-and-responsibilities)
9. [Git Workflow](#git-workflow)
10. [Design Guidelines](#design-guidelines)
11. [Sustainable Development Goals](#sustainable-development-goals)
12. [Roadmap](#roadmap)
13. [Academic Context](#academic-context)
14. [License](#license)
15. [Acknowledgments](#acknowledgments)

---

## Overview

**The Quiet Storm** is an interactive web platform that combines emotional tracking, psychological education and addiction awareness. It helps users identify and express their emotions, understand how addiction works, and find support resources, in an accessible, confidential and non-judgmental space.

The user journey follows five steps: **Feel → Identify → Understand → Explore → Track your progress.**

It is aimed at:

- people experiencing psychological difficulties,
- people facing addictive behaviors,
- people engaged in a recovery process.

> **Disclaimer:** The Quiet Storm is an information and guidance tool. It does not provide any diagnosis and does not replace a healthcare professional.

---

## Problem Statement and Objectives

**Problem statement:** How can we make the understanding of emotions and awareness of addictions more accessible through an inclusive and interactive digital platform?

**Objectives**

- Help users identify and express their emotions.
- Raise awareness of psychological experiences.
- Explain the mechanisms of addiction.
- Encourage prevention and help-seeking.
- Offer an accessible, confidential and non-judgmental experience.

---

## Features

The platform brings six modules together in one site, with one login, one database and one design. The interface is in French.

| # | Module | What users can do | Advanced features |
|---|--------|-------------------|-------------------|
| 1 | **Météo émotionnelle** (Emotional weather) | Pick the weather picture that matches their day, add a note and keep a journal. | Weekly summary, personal feelings and cards, cards proposed to the shared catalogue, messages triggered by repeated feelings. |
| 2 | **5 min de calme** (5 minutes of calm) | Follow short breathing, relaxation and meditation exercises, filtered by category, level and duration. | Timer, voice guide, category statistics, CSV and PDF export. |
| 3 | **Cycle invisible** (Addiction tracking) | Set a personal goal and record activities. | Two-chapter path, wellness passport with a reward, weekly report, statistics with CSV export. |
| 4 | **Rendez-vous** (Appointments) | Choose a professional and a date, then follow the request. | Booking assistant that understands simple sentences (local rules, no external service), calendar, consultation report by the doctor. |
| 5 | **Cercle d'entraide** (Support circle) | Publish a message under a nickname, reply, support, search, filter and sort. | Voice dictation, automatic masking of banned words, automatic hiding after 3 reports, limit on repeated posting, moderation and statistics. |
| 6 | **Événements** (Events) | Browse sponsored events, book a place, propose an event. | Waiting list with automatic promotion, sponsor levels, charts, CSV export of participants. |

There are three roles:

- **Member** (`utilisateur`): uses the six modules under a nickname.
- **Doctor** (`medecin`): approved by an administrator; manages their appointments, and takes part in the support circle and events.
- **Administrator** (`admin`): manages accounts and the Back Office of every module.

---

## Tech Stack

| Layer | Technology |
|-------|------------|
| Front end | HTML5, CSS3, JavaScript |
| Back end | PHP (object-oriented, MVC architecture) |
| Database | MySQL / MariaDB, accessed through PDO |
| Local server | XAMPP (Apache, PHP, MySQL) |
| Version control | Git and GitHub |
| Editor | Visual Studio Code |

---

## Architecture

The project follows the **MVC (Model, View, Controller)** pattern.

```
Esprit-PW-2A7-2027-TheQuietStorm/
├── README.md
└── thequietstorm/              # The integrated website
    ├── index.php               # Entry point
    ├── installer.php           # Creates the database (local use only)
    ├── config.php              # Settings and PDO connection
    ├── controller/             # Accounts, appointments, support circle
    ├── model/                  # Entity classes and support circle queries
    ├── helpers/                # Sessions, CSRF, access control, validation, e-mail
    ├── view/
    │   ├── front/              # Front Office (members and doctors)
    │   └── back/               # Back Office (administration)
    ├── modules/                # Modules that keep their own MVC folders
    │   ├── meteo/              # Météo émotionnelle
    │   ├── safespace/          # 5 min de calme
    │   ├── addiction/          # Cycle invisible
    │   └── sponsor/            # Événements
    ├── assets/                 # Shared CSS, JavaScript and images
    ├── sql/                    # Database scripts
    └── docs/                   # Integration notes
```

The `.zip` files at the root are earlier individual deliveries, kept as history.

| Part | Role |
|------|------|
| **Model** | Represents the data. |
| **View** | HTML pages that display the data. |
| **Controller** | Receives the request, checks it, works with the data, then shows a page or redirects. |

**Security:** hashed passwords, prepared PDO statements, escaped output, CSRF token on forms, role checks on protected pages, account lock after 5 failed logins, session timeout after 30 minutes.

---

## Database

- Database name: `quietstorm_9918`
- Full installation script: `thequietstorm/sql/installation_test.sql`
- Demo events and sponsors: `thequietstorm/sql/demo_sponsor.sql`
- Default local connection: host `localhost`, user `root`, empty password.

| Module | Tables |
|--------|--------|
| Accounts | `user`, `login_log`, `password_reset`, `compte_supprime` |
| Météo émotionnelle | `sentiment`, `sentiment_regle`, `meteo_scenario`, `meteo`, `meteo_proposition` |
| 5 min de calme | `categorie`, `exercice` |
| Cycle invisible | `progression`, `suivi` |
| Rendez-vous | `rendez_vous`, `consultation` |
| Cercle d'entraide | `forum_post`, `forum_reply`, `forum_report`, `forum_soutien` |
| Événements | `sponsor`, `evenement`, `inscription` |

All modules share the same `user` table. For example, one member can write many posts, and one post can receive many replies.

---

## Getting Started

### Prerequisites

- [XAMPP](https://www.apachefriends.org/) with PHP 8.1 or later (Apache, PHP and MySQL)
- [Git](https://git-scm.com/)

### Installation

1. **Start the services.** In the XAMPP Control Panel, start **Apache** and **MySQL**.

2. **Get the code**, then copy the `thequietstorm` folder directly into `C:\xampp\htdocs`:

   ```bash
   git clone https://github.com/syrineabbassi/Esprit-PW-2A7-2027-TheQuietStorm.git
   ```

   You should have `C:\xampp\htdocs\thequietstorm\index.php`.

3. **Create the database.** Open `http://localhost/thequietstorm/installer.php` and click **Installer la base**. It creates the tables, the administrator account and the demo events.

4. **Check the settings** in `thequietstorm/config.php` if your MySQL user or password is different from the default.

5. **Open the application:** `http://localhost/thequietstorm/`

The local administrator account is described in `thequietstorm/README.md`. Change its password after the first login. This setup is for local use only: do not put it online as it is.

Voice dictation needs Chrome or Edge, a microphone and an internet connection.

### Troubleshooting

| Problem | Solution |
|---------|----------|
| "Not Found" page, or a page without design | The `thequietstorm` folder is not directly inside `htdocs`. |
| "Erreur de connexion à la base de données" | MySQL is not started, the database is not installed, or the user or password in `config.php` is wrong. |
| No events in the catalogue | The demo events are in the past, or the demo script was not imported. |

---

## Team and Responsibilities

| Student | Module | Responsibility |
|---------|--------|----------------|
| Khalil Jarboui | Météo émotionnelle | Emotional weather journal, feelings, cards and weekly summary. |
| Syrine Abbassi | 5 min de calme | Breathing and relaxation exercises, voice guide, category statistics. |
| Meriem Houas | Cycle invisible | Addiction tracking path, wellness passport, weekly report. |
| Molka Miadi | Rendez-vous | Appointment booking, booking assistant, doctor's space. |
| Fatma Ben Halima | Cercle d'entraide | Support circle: posts, replies, support, voice dictation, reports and moderation. |
| Mehdi Snoussi | Événements | Events, sponsors, bookings and waiting list. |

---

## Git Workflow

Each module was developed on its own branch, then assembled into the integrated version in `thequietstorm/`.

| Branch | Content |
|--------|---------|
| `inscription` | Météo émotionnelle |
| `feature/safe-space` | 5 min de calme |
| `feature/membre-3` | Cycle invisible |
| `feature/molka` | Rendez-vous |
| `feature/forum-module` | Cercle d'entraide |
| `sponsor` | Événements |
| `integration/quiet-storm` | First version with the six modules together |
| `main` | Current integrated version |

To see each person's commits, open the repository's **Branches** page and choose a branch.

---

## Design Guidelines

The visual identity is inspired by nature after the storm: calm, soft and reassuring. All modules share the same theme (`thequietstorm/assets/theme.css`).

| Color | Hex | Use |
|-------|-----|-----|
| Aubergine | `#5A334A` | Titles, text, main buttons |
| Deep aubergine | `#3A1F2D` | Administration menu |
| Sage | `#7A917E` | Accents |
| Soft sage | `#E4EAE1` | Highlighted areas |
| Beige | `#F4EFE6` | Text on dark areas |
| Light beige | `#EBE2D3` | Page background |
| Off-white | `#F8F1E4` | Cards |

**Typography:** Newsreader for titles, DM Sans for text.
**Pictures:** one painted banner per module, in the same style.

---

## Sustainable Development Goals

| SDG | Contribution |
|-----|--------------|
| **SDG 3: Good Health and Well-being** | Mental health awareness, addiction prevention, guidance to support structures. |
| **SDG 4: Quality Education** | Education on mental health, fighting misconceptions and misinformation. |
| **SDG 9: Industry, Innovation and Infrastructure** | Use of web technologies for educational purposes. |
| **SDG 10: Reduced Inequalities** | Easy access to information, inclusive interface. |

---

## Roadmap

- [x] Analysis of existing platforms, use cases and graphic identity
- [x] MVC project structure
- [x] CRUD operations for each module
- [x] Form validation and security
- [x] Integration of the six modules
- [x] Community space with moderation (Cercle d'entraide)
- [x] Layout adapted to phones
- [ ] More resources and partnerships in Tunisia
- [ ] Progressive Arabic content
- [ ] Smarter recommendations

---

## Academic Context

Developed as part of the **Projet Technologies Web (PW), class 2A7**, 2nd year of the Engineering Program at **Esprit School of Engineering**, Tunisia. Academic year **2026–2027**.

---

## License

This project is licensed under the **MIT License**. You are free to use, modify and redistribute it, provided the original copyright notice is kept.

---

## Acknowledgments

- Esprit School of Engineering for the academic supervision.
- Our tutors and supervisors for their guidance.
- Reference platforms that inspired our analysis: [PsyQuilibre](https://psyquilibre.tn/), [Psycom](https://www.psycom.org/), [Mr Le Psy](https://mpsy.tn/) and [Drogues Info Service](https://www.drogues-info-service.fr/).
