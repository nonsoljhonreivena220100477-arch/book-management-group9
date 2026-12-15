# PLAN.md - Task Distribution Plan

**Group name:** Group 9
**Repository:** `book-management-group9`
**Project:** Book Management System (PHP 8.x, MySQL 8.x, Docker Compose)

## Task Distribution Plan

| Member name | Role | Assigned tasks / features | Branch name(s) | Target date |
|---|---|---|---|---|
| Nonsol, Jhon Reiven A. (Leader) | Project Lead / Repo Maintainer + DevOps / Docker Engineer | Create repo, add collaborators + instructor, branch protection, Projects board, Issues; `Dockerfile`, `docker-compose.yml`, `.env.example`, `.gitignore`; shared layout (`includes/header.php`, `includes/footer.php`); home page `index.php`; review and merge all PRs | `feature/docker-setup`, `feature/layout`, `feature/home-page` | Dec 13 - 14 |
| Mulles, Jerome | Database Engineer + Categories | `database/init.sql` (tables + seed data), `config/db.php` (PDO connection), Categories module (add / list, book count per category) | `feature/database-schema`, `feature/db-connection`, `feature/categories` | Dec 13 - 14 |
| Nanoz, Leanne Jae | Backend Developer (Books A) | Add book (`books/add.php`, shared `includes/book_form.php`), List books, Search by title/author + filter by category (`books/list.php`) | `feature/add-book`, `feature/list-books`, `feature/search-filter` | Dec 13 - 14 |
| Napa, Aljon | Backend Developer (Books B) + Validation + Merge-conflict exercise (Step 1) | Edit book (`books/edit.php`), Delete book with confirmation (`books/delete.php`, `assets/js/app.js`), server-side form validation; merge-conflict exercise: change the `<h1>` title in `src/index.php` and open the first PR (Issue #18) | `feature/edit-book`, `feature/delete-book`, `fix/form-validation`, `feature/title-napa` | Dec 15 |
| Navea, Merielyn | Frontend / UI Developer + QA / Documentation + Merge-conflict exercise (Step 2, resolver) | CSS and responsive layout (`assets/css/style.css`), resolve the merge conflict on the same `<h1>` line of `src/index.php`, test every feature and file bug Issues, README (description, setup steps, screenshots, member list, Merge Conflict Log), update PLAN.md | `feature/ui-styling`, `feature/title-navea`, `docs/readme`, `fix/ui-bugs` | Dec 16 |

## Dependency order (who needs whom)

1. Nonsol: repo + protection + Docker skeleton + layout + home page (Dec 13 - 14) - everyone else branches from this.
2. Mulles: `init.sql` + `db.php` + categories (Dec 13 - 14) - needed by all PHP pages.
3. Nanoz: add + list + search/filter (Dec 13 - 14).
4. Napa: edit + delete + validation (Dec 15) - uses `includes/book_form.php` from Nanoz. Then merge-conflict Step 1.
5. Navea: styling, merge-conflict Step 2 (resolve), QA, README (Dec 16) - tests the finished app.

## Merge-conflict exercise

- **Who:** Napa and Navea (Mulles and Nanoz are no longer part of it).
- **File / line:** `src/index.php`, the line `<h1>Book Management System</h1>` (requires `feature/home-page` to be merged first).
- **Branches:** `feature/title-napa` (Napa) and `feature/title-navea` (Navea), both created from the same `main` before any of the two PRs is merged.
- **Flow:** Napa opens the PR first (Closes #18, reviewer: Navea) -> Nonsol merges it after approval -> Navea's PR shows "This branch has conflicts" -> Navea resolves locally (`git pull origin main`) and pushes -> Napa approves with at least one comment -> Nonsol merges.
- **Documentation:** Navea puts 3 screenshots (conflict on PR, conflict markers in VS Code, resolved PR) in the README Merge Conflict Log. Issue #18 is assigned to Napa and Navea.
- See `docs/GIT_GUIDE.md`, section 7.

## Team agreements

- **Branch naming:** `feature/<short-name>`, `fix/<short-name>`, `docs/<short-name>` (example: `feature/add-book`)
- **Commit message format:** short, verb-first message (example: `Add search by author on book list`)
- **Review rule:** every Pull Request needs at least 1 approval from another member before merging
- **No one pushes directly to `main`**
- **PR description** must contain `Closes #<issue-number>` and a screenshot if the change is visible
- **Reviewer pairs (final):**

| Author | Reviewer |
|---|---|
| Nonsol | Mulles |
| Mulles | Nonsol |
| Nanoz | Mulles |
| Napa (features) | Nanoz |
| Navea (features) | Nonsol |
| Napa (merge-conflict PR) | Navea |
| Navea (merge-conflict PR) | Napa |

  (Nonsol, as maintainer, merges after approval. Every member, including Napa and Navea, reviews at least one PR.)
- **Communication:** group chat for daily updates; a short check-in each lab day; blockers posted in the related GitHub Issue. Navea tells the group chat once `feature/title-navea` is branched.
- **Definition of done:** feature works in Docker (`docker compose up -d --build`), uses prepared statements, PR approved and merged, Issue closed, card moved to Done.

## Issues (one per task)

18 Issues, one per task, each with an assignee (Issue #18 = merge conflict, assigned to Napa and Navea). See `docs/ISSUES.md` for the full list with titles, assignees and labels. Created with `docs/create-issues.sh` or by hand.
