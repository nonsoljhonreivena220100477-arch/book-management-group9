# PLAN.md - Task Distribution Plan

**Group name:** _(Group 9)_
**Repository:** `book-management-group9>`
**Project:** Book Management System (PHP 8.x, MySQL 8.x, Docker Compose)

## Task Distribution Plan

| Member name | Role | Assigned tasks / features | Branch name(s) | Target date |
|---|---|---|---|---|
| Nonsol, Jhon Reiven A. (Leader) | Project Lead / Repo Maintainer + DevOps / Docker Engineer | Create repo, add collaborators + instructor, branch protection, Projects board, Issues; `Dockerfile`, `docker-compose.yml`, `.env.example`, `.gitignore`; shared layout (`includes/header.php`, `includes/footer.php`); home page `index.php`; review and merge PRs | `feature/docker-setup`, `feature/layout`, `feature/home-page` | Dec 13 - 14 |
| Mulles, Jerome | Database Engineer + Categories | `database/init.sql` (tables + seed data), `config/db.php` (PDO connection), Categories module (add / list) | `feature/database-schema`, `feature/db-connection`, `feature/categories` | Dec 13 - 14 |
| Nanoz, Leanne Jae | Backend Developer (Books A) | Add book (`books/add.php`, shared `includes/book_form.php`), List books, Search by title/author + filter by category (`books/list.php`) | `feature/add-book`, `feature/list-books`, `feature/search-filter` | Dec 13 - 14 |
| Napa, Aljon | Backend Developer (Books B) + Validation | Edit book (`books/edit.php`), Delete book with confirmation (`books/delete.php`, `assets/js/app.js`), server-side form validation | `feature/edit-book`, `feature/delete-book`, `fix/form-validation` | Dec 15 |
| Navea, Merielyn | Frontend / UI Developer + QA / Documentation | CSS and responsive layout (`assets/css/style.css`), test every feature and file bug Issues, README (description, setup steps, screenshots, member list, Merge Conflict Log) | `feature/ui-styling`, `docs/readme`, `fix/ui-bugs` | Dec 16 |

## Dependency order (who needs whom)

1. Nonsol: repo + protection + Docker skeleton + layout (Dec 13) - everyone else branches from this.
2. Mulles: `init.sql` + `db.php` (Dec 13) - needed by all PHP pages.
3. Nanoz: add + list + search (Dec 13 - 14).
4. Napa: edit + delete (Dec 15) - uses `includes/book_form.php` from Nanoz.
5. Navea: styling, QA, README (Dec 16) - tests the finished app.

Merge-conflict exercise: **Mulles and Nanoz** on **Dec 14** (see `docs/GIT_GUIDE.md`, section 5).

## Team agreements

- **Branch naming:** `feature/<short-name>`, `fix/<short-name>`, `docs/<short-name>` (example: `feature/add-book`)
- **Commit message format:** short, verb-first message (example: `Add search by author on book list`)
- **Review rule:** every Pull Request needs at least 1 approval from another member before merging
- **No one pushes directly to `main`**
- **PR description** must contain `Closes #<issue-number>` and a screenshot if the change is visible
- **Reviewer pairs:**

| Author | Reviewer |
|---|---|
| Nonsol | Mulles |
| Mulles | Nonsol |
| Nanoz | Mulles |
| Napa | Nanoz |
| Navea | Nonsol |

  (Nonsol, as maintainer, also merges after approval. Each member reviews at least one PR.)
- **Communication:** group chat for daily updates; a short check-in each lab day; blockers posted in the related GitHub Issue.
- **Definition of done:** feature works in Docker (`docker compose up -d --build`), uses prepared statements, PR approved and merged, Issue closed, card moved to Done.

## Issues (one per task)

See `docs/ISSUES.md` for the full list with titles, assignees and labels. Create them with `docs/create-issues.sh` or by hand.
