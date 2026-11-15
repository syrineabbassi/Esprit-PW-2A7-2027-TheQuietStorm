# The Quiet Storm – Mental Health & Addiction Awareness Platform

> *Un esprit plus sain, un avenir plus lumineux.*

## Overview

This project was developed as part of the **PW – Projet Technologies Web, 2nd Year Engineering Program** at **Esprit School of Engineering** (Academic Year 2026–2027).

**The Quiet Storm** is an interactive web platform that combines emotional tracking, psychological education and addiction awareness. It helps users identify and express their emotions, understand how addiction works, and find support resources, in an accessible, confidential and non-judgmental space.

The user journey follows five steps: **Feel → Identify → Understand → Explore → Track your progress**.

> ⚠️ The Quiet Storm is an information and guidance tool. It does not provide any diagnosis and does not replace a healthcare professional.

## Table of Contents

- [Overview](#overview)
- [Features](#features)
- [Tech Stack](#tech-stack)
- [Architecture](#architecture)
- [Contributors](#contributors)
- [Academic Context](#academic-context)
- [Getting Started](#getting-started)
- [Contribution](#contribution)
- [License](#license)
- [Acknowledgments](#acknowledgments)

## Features

| Module | Description |
|---|---|
| **Administration** | Manage users, roles, content and platform resources (Back Office). |
| **Emotional Weather** | Users log their daily emotional state through a symbolic weather metaphor. |
| **5 Minutes Safe Space** | Short breathing, relaxation and meditation exercises. |
| **Letters to Myself** | A private space to write letters to oneself, with writing prompts. |
| **Invisible Cycle** | An interactive walkthrough of the stages of the addiction cycle. |
| **Beyond the Streak** | Track and celebrate personal progress, efforts and achievements. |

## Tech Stack

### Frontend
- HTML5
- CSS3
- JavaScript

### Backend
- PHP (MVC architecture)
- MySQL

<!-- ✏️ Adjust this list to the technologies you actually use. -->

## Architecture

```
the-quiet-storm/
├── config/          # Database configuration
├── controller/      # Controllers (one per module)
├── model/           # Entity classes
├── view/
│   ├── front/       # Front Office (users)
│   └── back/        # Back Office (administration)
├── assets/          # CSS, JS, images
└── README.md
```

- **Front Office**: the public part of the platform, for visitors and users.
- **Back Office**: restricted to administrators and authorized users.

## Contributors

| Student | Module |
|---|---|
| Molka Miadi | Administration |
| Khalil Jarboui | Emotional Weather |
| Syrine Abbassi | 5 Minutes Safe Space |
| Fatma Ben Hlima | Letters to Myself |
| Meriem Houas | Invisible Cycle |
| Mehdi Snoussi | Beyond the Streak |

## Academic Context

Developed at **Esprit School of Engineering – Tunisia**
PW – 2A77 | 2026–2027

This project also contributes to the UN Sustainable Development Goals: **SDG 3** (Good Health and Well-being), **SDG 4** (Quality Education), **SDG 9** (Innovation) and **SDG 10** (Reduced Inequalities).

## Getting Started

### Prerequisites
- [XAMPP](https://www.apachefriends.org/) (Apache + PHP + MySQL)
- [Git](https://git-scm.com/)

### Installation

1. Clone the repository:
   ```bash
   git clone https://github.com/<your-org>/Esprit-PW-2A77XX-2027-TheQuietStorm.git
   cd Esprit-PW-2A7XX-2027-TheQuietStorm
   ```
2. Move the project folder into `xampp/htdocs/`.
3. Start **Apache** and **MySQL** from the XAMPP control panel.
4. Create the database:
   * Open `http://localhost/phpmyadmin`
   * Create a database named `quiet_storm`
   * Import the file `database/quiet_storm.sql`
5. Open the app at `http://localhost/Esprit-PW-2A7XX-2027-TheQuietStorm/`

## Contribution

1. Fork the project.
2. Create a branch: `git checkout -b feature/my-feature`
3. Commit your changes: `git commit -m "Add my feature"`
4. Push the branch: `git push origin feature/my-feature`
5. Open a **Pull Request**.

## License

This project is licensed under the **MIT License**. You are free to use, modify and redistribute it, provided the original copyright notice is kept.

## Acknowledgments

- **Esprit School of Engineering** for the academic supervision.
- Our tutors and PI supervisors for their guidance.
- Reference platforms that inspired our analysis: PsyQuilibre, Psycom, Mr Le Psy, Drogues Info Service.
