# Book Management System

A small web app that lets a librarian or admin keep a record of books: add, view, search, update and delete them, and manage categories. Built by Group 9 as a Git and GitHub team collaboration activity.

**Repository:** `book-management-group9`
**Tech stack:** PHP 8.2 (Apache), MySQL 8.0, Docker Compose, PDO prepared statements.

## Features

- Add, list, edit and delete books (delete asks for confirmation)
- Search by title or author, filter by category
- Server-side validation on the add and edit forms
- Manage categories (add / list, with number of books per category), stored in their own table
- Home page with book, copy and category counts
- One-command Docker setup (app + MySQL + phpMyAdmin)

## Setup

Requirements: Git, Docker Desktop (running) and Docker Compose.

```bash
git clone https://github.com/<owner>/book-management-group9.git book-management
cd book-management
cp .env.example .env
docker compose up -d --build
```

On Windows without `cp`, copy `.env.example` and rename the copy to `.env`.

- App: http://localhost:8080
- phpMyAdmin: http://localhost:8081 (use the DB_USER / DB_PASSWORD from your `.env`)

Ports 8080 and 8081 must be free. Stop any other project using them first (`docker compose down`).

The database is created and seeded automatically from `database/init.sql` the first time the `db` container starts. If you see "Connection refused" on first open, wait 20-30 seconds and refresh (MySQL is still starting). To reset the database:

```bash
docker compose down -v
docker compose up -d --build
```

Edit `.env` to set your own passwords. Never commit `.env`. Do not change `DB_NAME`: `book_management` is hardcoded in `database/init.sql`.

## Folder structure

```
book-management/
├── docker-compose.yml
├── Dockerfile
├── .env.example
├── .gitignore
├── PLAN.md
├── README.md
├── database/init.sql
├── docs/            (git guide, issue list, screenshots)
└── src/
    ├── config/db.php
    ├── includes/    (header, footer, shared book form)
    ├── books/       (add, list, edit, delete)
    ├── categories/
    ├── assets/      (css, js)
    └── index.php
```

## Members and roles

| Member | Role |
|---|---|
| Nonsol, Jhon Reiven A. (Leader) | Project Lead / Repo Maintainer, DevOps / Docker, layout and home page |
| Mulles, Jerome | Database Engineer, Categories |
| Nanoz, Leanne Jae | Backend Developer (add, list, search/filter) |
| Napa, Aljon | Backend Developer (edit, delete, validation), merge-conflict exercise (Step 1) |
| Navea, Merielyn | Frontend / UI, QA and Documentation, merge-conflict exercise (Step 2, resolver) |

See [PLAN.md](PLAN.md) for the full task distribution, reviewer pairs and team agreements.

## Screenshots

![Home page](docs/screenshots/home.png)
![Book list](docs/screenshots/list.png)
![Add form](docs/screenshots/add.png)
![Search](docs/screenshots/search.png)
![Categories](docs/screenshots/categ.png)

## Merge Conflict Log

**Participants:** Napa, Aljon (Step 1) and Navea, Merielyn (Step 2, resolver). Issue #18.
**File:** `src/index.php`, the `<h1>` line of the home page.
**Branches:** `feature/title-napa` and `feature/title-navea`, both created from the same `main`.

| Branch | Change to the `<h1>` line |
|---|---|
| `feature/title-napa` | `<h1>Library Book Records</h1>` |
| `feature/title-navea` | `<h1>Our Book Catalog</h1>` |

**What happened:** Napa's PR was approved by Navea and merged first by Nonsol. Navea's PR then showed "This branch has conflicts" because both branches changed the same line.

**How it was resolved:** Navea ran `git checkout feature/title-navea` and `git pull origin main`, opened `src/index.php` in VS Code, removed the `<<<<<<<`, `=======` and `>>>>>>>` markers, kept the final title, then ran `git add`, `git commit -m "Resolve merge conflict in index.php"` and `git push`. Napa approved the PR (with a comment) and Nonsol merged it.

1. Conflict shown on the PR: `docs/screenshots/conflict-pr.png`
2. Conflict markers in VS Code: `docs/screenshots/conflict-vscode.png`
3. Resolved PR: `docs/screenshots/conflict-resolved.png`

![Conflict on PR](docs/screenshots/conflict-pr.png)
![Conflict markers in VS Code](docs/screenshots/conflict-vscode.png)
![Resolved PR](docs/screenshots/conflict-resolved.png)

## Test checklist (QA)

- [x] `docker compose up -d --build` works on a clean clone (`docker compose down -v` first)
- [x] Add book (valid and invalid input)
- [x] List shows all books
- [x] Search by title, search by author, filter by category
- [x] Edit book saves changes
- [x] Delete shows confirmation; Cancel does not delete; OK removes the book
- [x] Add category; duplicate category is rejected
- [x] No `.env` or real password in the repo (`git ls-files` shows only `.env.example`)
