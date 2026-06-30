# 🏆 CEB Tactical Operations

![PHP](https://img.shields.io/badge/PHP-8.4-777BB4?logo=php&logoColor=white)
![Symfony](https://img.shields.io/badge/Symfony-8.1-000000?logo=symfony&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8.4-4479A1?logo=mysql&logoColor=white)
![Doctrine ORM](https://img.shields.io/badge/Doctrine_ORM-3.6-FC6A31?logo=doctrine&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-v4-06B6D4?logo=tailwindcss&logoColor=white)
![Stimulus](https://img.shields.io/badge/Stimulus-3.2-77E8B9?logo=stimulus&logoColor=black)
![Docker](https://img.shields.io/badge/Docker-Compose-2496ED?logo=docker&logoColor=white)
![PHPUnit](https://img.shields.io/badge/PHPUnit-13-3776AB?logo=php&logoColor=white)
![PHPStan](https://img.shields.io/badge/PHPStan-level_7-2A5EAF)
![License](https://img.shields.io/badge/license-Local_only-lightgrey)

> 🎮 The app that turns CEB prep into an epic adventure for the kids!

---

## 🎓 What is the CEB?

The **Certificat d'Études de Base (CEB)** is the official certificate marking the end of primary school in French-speaking Belgium. It is awarded after a national external exam taken by pupils, usually around age 12 (the end of 6th primary year). The exam covers French (reading and writing), mathematics, and "éveil" (history, geography and science), and is administered over several days in June.

A solid CEB result is the gateway to secondary education, which is why families often spend the months beforehand practising with past papers. This project turns that practice into a game.

## 🎯 Goal

An interactive quiz application to train for the **Certificat d'Études de Base (CEB)** exams of French-speaking Belgium. Based on the official questionnaires from previous years (2022, 2023, 2024, 2025), it gamifies learning to make revisions fun and effective for the child preparing the exam.

> ⚠️ Local application only — no online deployment planned.

---

## 📋 Decisions recap

### 📚 Subjects

The official CEB covers French, mathematics and "éveil" (history/geography + science). This app currently focuses on the three subjects that can be auto-graded from the past papers:

| Subject | Included | Note |
|---------|----------|------|
| 🔢 Mathematics | ✅ | Numbers, Operations, Solids & Shapes, Measurements, Data handling |
| 🏛️ Awareness — History & Geography | ✅ | |
| 🔬 Awareness — Science (Scientific initiation) | ✅ | |
| 🇫🇷 French — Reading & Writing | ⏳ | Not yet imported |
| 👂 French — Listening | ❌ | No audio available |

### ❓ Question types

| Type | Description | Interaction |
|------|-------------|-------------|
| 🔘 Single-choice MCQ | One correct answer | Radio buttons |
| ☑️ Multiple-choice MCQ | Several correct answers | Checkboxes |
| ✅❌ True/False | Sometimes with "Can't tell" | Radio buttons |
| 📊 Table/Grid | Grid with checkboxes per row | Interactive table, feedback on the whole |
| 🔀 Chronological order | Reorder items | Drag & Drop |
| 📝 Open answer | — | ❌ Excluded (auto-grading impossible) |

### 📁 Question encoding

- Format: **YAML**
- Source: CEB 2022, 2023, 2024, 2025 (questionnaires + portfolios in `/docs`)
- Years are mixed — no per-year selection
- Encoding done by AI from the official PDFs

**334 questions across 3 files:**

| Subject | File | Questions |
|---------|------|-----------|
| 🔢 Mathematics | `data/questions/mathematiques.yaml` | 132 |
| 🔬 Science | `data/questions/sciences.yaml` | 120 |
| 🏛️ Awareness History/Geo | `data/questions/eveil_histoire_geo.yaml` | 82 |

Distribution per exam year: **2022** (55), **2023** (72), **2024** (45), **2025** (162).

Each YAML file starts with a top-level `questions:` key holding a list of entries. Typical structure:
```yaml
questions:
  - id: sci_2024_01
    year: 2024
    subject: sciences
    type: qcm_multiple
    points: 2
    question: "Which of these are human senses? (Several answers)"
    choices:
      - label: "Smell"
        correct: true
      - label: "Breathing"
        correct: false
    explanation: "Explanation shown after answering"
```

---

## 🎮 Gamification

### ⚡ Points & score system

- Score displayed at the end of a session (X/20)
- Success percentage

### 🔥 Streak (run of correct answers)

- **Real-time** counter visible during the session
- Resets to zero on a wrong answer
- Rewarded with XP bonuses and badges

### ⭐ XP & Levels system

**XP gains:**

| Action | XP |
|--------|----|
| ✅ Correct answer | +10 XP |
| ❌ Wrong answer | 0 XP |
| 🔥 Streak 5 bonus | +20 XP |
| 🔥 Streak 10 bonus | +50 XP |
| 🏁 Session completed | +30 XP |
| 💯 Flawless (20/20) | +100 XP |

**Level tiers:**

| Level | XP required | Title |
|-------|-------------|-------|
| 1 | 0 | Recruit |
| 2 | 100 | Soldier |
| 3 | 300 | Corporal |
| 4 | 600 | Sergeant |
| 5 | 1000 | Lieutenant |
| 6 | 1500 | Captain |
| 7 | 2200 | Commander |
| 8 | 3000 | General |

### 🏅 Badges & Trophies

**14 badges** across 4 categories, seeded by `app:init-game`.

**Progression:**
- 🥇 **First step** — Complete your first session
- 📅 **CEB 2022 completed** — Answer all CEB 2022 questions
- 📅 **CEB 2023 completed** — Answer all CEB 2023 questions
- 📅 **CEB 2024 completed** — Answer all CEB 2024 questions
- 📅 **CEB 2025 completed** — Answer all CEB 2025 questions

**Performance:**
- 💯 **Flawless** — 20/20 on a session
- 🌟 **Excellent** — 18/20 or more on a session
- 💪 **Persistent** — Complete 10 sessions in total

**Streak:**
- 🔥 **On fire** — Streak of 5 consecutive correct answers
- ⚡ **Unstoppable** — Streak of 10
- 🤖 **Machine** — Streak of 20

**Per subject:**
- 🔢 **Math whiz** — 90%+ on a Math session
- 🏛️ **Historian** — 90%+ on a History/Geography session
- 🔬 **Scientist** — 90%+ on a Science session

---

## 🕹️ Session flow

### 1. 🏠 Dashboard (home page)
- Personalized welcome message for the child
- Current level + XP bar
- Current streak
- "Start a session" button
- Latest badges earned
- Progress summary per subject

### 2. 🚀 Starting a session
- Mode selection:
  - **By subject**: Math, History/Geography, Science
  - **Random mix**: A bit of everything
- 20 questions per session (fixed), drawn at random
- Already-answered questions are excluded until the bank runs out
- Years are mixed (no per-year filter)

### 3. 🎯 During the session (Symfony UX Live Component)
- One question per step
- Progress indicator (question 3/20)
- Current streak visible in real time
- **Immediate feedback** after each validated answer
- Explanation shown if available
- "Next question" button

### 4. 🏆 Results page (end of session)
- Final score (X/20)
- XP earned + animation on level up
- Badges unlocked during the session
- Recap of the 20 answers

### 5. 📊 Profile / stats page
- History of all sessions
- All badges (earned 🔓 and locked 🔒)
- Statistics per subject

---

## 🐣 Easter Eggs

Hidden nods to the kids' favorite games:
- 🎮 **Call of Duty Black Ops** — References to the prestige system, "killstreak"-style messages for correct-answer runs, CoD-inspired badge names ("First Blood"...)
- 🧱 **Roblox** — References and nods scattered through the encouragement texts and the interface

---

## 🛠️ Tech stack

| Component | Technology |
|-----------|------------|
| 🖥️ Framework | Symfony 8.1 |
| 🐘 Language | PHP 8.4 |
| 📝 Quiz | Symfony UX Live Components |
| 🗄️ Database | MySQL 8.4 (Docker) + Doctrine ORM |
| 🎨 CSS | Tailwind CSS v4 |
| ⚡ JS | Stimulus + Turbo |
| 📦 Question data | YAML files |

### 📂 Question sources

Files in `/docs`:
- `questionnaires-ceb-2022.pdf` + `portfolio-ceb-2022.pdf`
- `questionnaires-ceb-2023.pdf` + `portfolio-ceb-2023.pdf`
- `questionnaires-ceb-2024.pdf` + `portfolio-ceb-2024.pdf`
- `questionnaires-ceb-2025.pdf` + `portfolio-ceb-2025.pdf`

### ⚙️ Setup

- **Symfony + PHP**: Installed by the developer
- **MySQL**: Docker (set up by the developer)
- **Frontend dependencies**: Asset Mapper + ImportMap (no npm/Webpack)

```bash
make run                                # Docker + Symfony server
make tailwind                           # Tailwind watch mode
make abort                              # Stop everything
make test                               # Run PHPUnit tests
make stan                               # Run PHPStan static analysis
php bin/console app:init-game           # Seed player + 14 badges (idempotent)
php bin/console app:init-game --reset   # Reset everything
```

### 🧪 Tests & quality

- **PHPUnit 13** — fast, database-free unit tests under `tests/` (`make test`)
- **PHPStan** level 7 static analysis (`make stan`)

| Test suite | What it covers |
|------------|----------------|
| `GamificationServiceTest` | XP gains, streak bonuses, level thresholds & level-up |
| `EasterEggServiceTest` | Killstreak messages, streak emojis, level-up messages |
| `QuestionLoaderTest` | YAML loading, **unique IDs & valid types** across all 334 questions |
| `SessionManagerTest` | Answer-grading engine for all 5 question types |
| `QuestionTest` / `QuizSessionDataTest` | DTO logic (correct choices, step navigation) |

> Functional tests for badges, Doctrine repositories and controllers require a test database and are not included yet.

---

## 🚀 Let's go!

> *"The CEB is like a final boss... But with CEB Tactical Operations, the kids have the cheat code!"* 💪🎮
