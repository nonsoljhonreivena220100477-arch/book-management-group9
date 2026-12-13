#!/usr/bin/env bash
# Optional helper: creates all Issues with the GitHub CLI (gh).
# 1) Install gh and run:  gh auth login
# 2) Run this inside your cloned repo, after editing the GitHub usernames below.
set -e

NONSOL="github-username-of-nonsol"
MULLES="github-username-of-mulles"
NANOZ="github-username-of-nanoz"
NAPA="github-username-of-napa"
NAVEA="github-username-of-navea"

issue() { gh issue create --title "$1" --assignee "$2" --body "$3"; }

issue "Set up repo, collaborators, instructor access and branch protection" "$NONSOL" "Settings > Collaborators and Branches. Due Dec 13."
issue "Create GitHub Projects board and add all Issues" "$NONSOL" "Columns: To Do, In Progress, In Review, Done. Due Dec 13."
issue "Add Dockerfile, docker-compose.yml, .env.example and .gitignore" "$NONSOL" "App must run with docker compose up -d --build. Due Dec 13."
issue "Create shared layout (header and footer)" "$NONSOL" "includes/header.php and includes/footer.php. Due Dec 14."
issue "Create home page with summary counts" "$NONSOL" "src/index.php. Due Dec 14."
issue "Write database/init.sql (tables and seed data)" "$MULLES" "categories and books tables with sample data. Due Dec 13."
issue "Create PDO connection in config/db.php" "$MULLES" "Host is db, credentials from env. Due Dec 13."
issue "Add Categories page (add and list)" "$MULLES" "categories/index.php, prepared statements. Due Dec 14."
issue "Add book form and insert query" "$NANOZ" "books/add.php and includes/book_form.php. Due Dec 14."
issue "List all books in a table" "$NANOZ" "books/list.php. Due Dec 14."
issue "Search by title or author and filter by category" "$NANOZ" "Extend books/list.php. Due Dec 14."
issue "Edit book" "$NAPA" "books/edit.php. Due Dec 15."
issue "Delete book with confirmation prompt" "$NAPA" "books/delete.php and assets/js/app.js. Due Dec 15."
issue "Add server-side form validation" "$NAPA" "Validate title, author, ISBN, year, quantity. Due Dec 15."
issue "Style the app with CSS (responsive)" "$NAVEA" "assets/css/style.css. Due Dec 16."
issue "Test all features and file bug Issues" "$NAVEA" "QA checklist in README. Due Dec 16."
issue "Write README (description, setup, screenshots, members, conflict log)" "$NAVEA" "Due Dec 16."
issue "Merge conflict exercise (index.php page title)" "$MULLES" "Mulles and Nanoz edit the same line on different branches. Due Dec 14."
