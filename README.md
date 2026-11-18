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

The platform is organized into six modules.

| # | Module | Description |
|---|--------|-------------|
| 1 | **Seeds of positivity** |users discover uplifting affirmations that encourage self-confidence, self-love, and personal growth. |
| 2 | **Emotional Weather** | Users log their daily emotional state through a symbolic weather metaphor. |
| 3 | **5 Minutes Safe Space** | Short breathing, relaxation and meditation exercises, organized by category, duration and level. |
| 4 | **Letters to Myself** | A private space to write letters to oneself, with writing prompts. |
| 5 | **Invisible Cycle** | An interactive walkthrough of the stages of the addiction cycle. |
| 6 | **Beyond the Streak** | Track and celebrate personal progress, efforts and achievements. |

The platform has two parts:

- **Front Office:** the visible part, for visitors and users.
- **Back Office:** restricted to administrators and authorized users.

---

## Tech Stack

| Layer | Technology |
|-------|------------|
| Front end | HTML5, CSS3, JavaScript |
| Back end | PHP (object-oriented, MVC architecture) |
| Database | MySQL, accessed through PDO |
| Local server | XAMPP (Apache, PHP, MySQL) |
| Version control | Git and GitHub |
| Editor | Visual Studio Code |

---

## Architecture

The project follows the **MVC (Model, View, Controller)** pattern.

```
Esprit-PW-2A7-2027-TheQuietStorm/
├── config/            # Database connection (PDO)
├── controller/        # Controllers, one or more per module
├── model/             # Entity classes and database access
├── view/
│   ├── front/         # Front Office (users)
│   └── back/          # Back Office (administration)
├── assets/
│   ├── css/           # Stylesheets
│   ├── js/            # JavaScript files
│   └── images/        # Images and icons
├── database/          # SQL scripts
├── index.php          # Entry point
└── README.md
```

| Part | Role |
|------|------|
| **Model** | Talks to the database with PDO and represents the data. |
| **View** | HTML and CSS pages that display the data. |
| **Controller** | Receives the request, calls the model, then chooses the view. |

Request flow: **URL → `index.php` → Controller → Model → Controller → View**.

---

## Database

- Database name: `quiet_storm`
- Script: `database/quiet_storm.sql`
- Default local connection: host `localhost`, user `root`, empty password.

Example, module *5 Minutes Safe Space*:

| Table | Main columns |
|-------|--------------|
| `categorie` | `id_categorie` (PK), `nom_categorie`, `description`, `icone` |
| `exercice` | `id_exercice` (PK), `nom_exercice`, `description`, `duree`, `instructions`, `image`, `niveau`, `id_categorie` (FK) |

Relationship: one category contains zero or many exercises (0,N), and each exercise belongs to exactly one category (1,1).

---

## Getting Started

### Prerequisites

- [XAMPP](https://www.apachefriends.org/) (Apache, PHP and MySQL)
- [Git](https://git-scm.com/)
- [Visual Studio Code](https://code.visualstudio.com/)

### Installation

1. **Start the services.** In the XAMPP Control Panel, start **Apache** and **MySQL**.

2. **Clone the repository** into the `htdocs` folder:

   ```bash
   cd C:\xampp\htdocs
   git clone https://github.com/syrineabbassi/Esprit-PW-2A7-2027-TheQuietStorm.git
   cd Esprit-PW-2A7-2027-TheQuietStorm
   ```

3. **Create the database.**
   - Open `http://localhost/phpmyadmin`.
   - Click **Import**, choose `database/quiet_storm.sql`, then click **Import**.

4. **Check the connection settings** in `config/` if your MySQL user or password is different from the default.

5. **Open the application:**

   ```
   http://localhost/Esprit-PW-2A7-2027-TheQuietStorm/
   ```

### Troubleshooting

| Problem | Solution |
|---------|----------|
| "Not Found" page | The project folder is not directly inside `htdocs`, or it is nested twice. |
| "Erreur de connexion" | MySQL is not started, or the database name, user or password is wrong. |
| Page shows no data | The SQL script was not imported. |

---

## Team and Responsibilities

| Student | Module | Responsibility |
|---------|--------|----------------|
| Molka Miadi | Seeds of positivity | creating positive affirmations that inspire self-confidence and growth. |
| Khalil Jarboui | Emotional Weather | Track users' moods and emotions. |
| Syrine Abbassi | 5 Minutes Safe Space | Breathing and relaxation exercises. |
| Fatma Ben Hlima | Letters to Myself | Personal letters and writing prompts. |
| Meriem Houas | Invisible Cycle | Interactive journey through the addiction cycle. |
| Mehdi Snoussi | Beyond the Streak | Progress tracking and personal achievements. |

---

## Git Workflow

Each student works on their own branch and never pushes directly to `main`.

```bash
git checkout -b feature/<module-name>     # create your branch
git add .
git commit -m "Short and clear description"
git push -u origin feature/<module-name>
```

Then open a **Pull Request** on GitHub so the team can review it before merging into `main`.

Before starting to work each day:

```bash
git checkout main
git pull
git checkout feature/<module-name>
git merge main
```

---

## Design Guidelines

The visual identity is inspired by forest and nature: calm, serenity and reconnection with oneself.

| Color | Hex |
|-------|-----|
| Merlot | `#350B1B` |
| Aubergine | `#451437` |
| Prune | `#6B3A5B` |
| Bordeaux | `#6B2430` |
| Cream | `#F1EAD2` |
| Limestone | `#D8C79B` |
| Taupe | `#B39F86` |
| Eucalyptus | `#7E8D6B` |
| Olive dark | `#3B4216` |
| Mountain View | `#3B5226` |
| Pine Grove | `#12281F` |
| Navy Blue | `#0B3C5D` |

**Typography:** an editorial serif font for titles, a readable sans-serif font for text.
**Decorative elements:** thin lines, concentric patterns and overlays.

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
- [ ] CRUD operations for each module
- [ ] Form validation and security
- [ ] Mobile version
- [ ] More resources and partnerships in Tunisia
- [ ] Progressive Arabic content
- [ ] Smarter recommendations
- [ ] Community space, only once human moderation and suitable safety procedures are available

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
