# Git and GitHub Guide for the Team

IMPORTANT: The grader checks **each member's own commits and PRs**. Do not push this whole project from one account in one commit. Each member should add their own files (listed in PLAN.md) on their own branch, in several small commits, and open their own PR.

## 1. Nonsol (Leader) - one-time repository setup

1. On GitHub: New repository `book-management-<group-name>`, add a README and a **PHP** `.gitignore`.
2. Settings > Collaborators: invite Mulles, Nanoz, Napa, Navea and the instructor.
3. Settings > Branches > Add rule for `main`: require a pull request, require 1 approval.
   (Do step 4 BEFORE enabling the rule, or push the first commit through a PR.)
4. Push the starting files (this is Nonsol's own work):

```bash
git clone https://github.com/<owner>/<repo>.git
cd <repo>
# copy PLAN.md, Dockerfile, docker-compose.yml, .env.example, .gitignore into the repo folder
git checkout -b feature/docker-setup
git add Dockerfile
git commit -m "Add Dockerfile for PHP 8.2 Apache"
git add docker-compose.yml
git commit -m "Add docker-compose with web, db and phpmyadmin"
git add .env.example .gitignore
git commit -m "Add env example and gitignore"
git add PLAN.md
git commit -m "Add task distribution plan"
git push -u origin feature/docker-setup
```

Then open a PR; a teammate reviews and approves; merge.
5. Create the Issues (`docs/ISSUES.md` or `docs/create-issues.sh`) and the Projects board (To Do, In Progress, In Review, Done).

## 2. Every member - configure and clone

```bash
git config --global user.name "Your Full Name"
git config --global user.email "your-github-email@example.com"
git clone https://github.com/<owner>/<repo>.git
cd <repo>
cp .env.example .env
docker compose up -d --build
```

## 3. Feature-branch workflow (repeat per task)

```bash
git checkout main
git pull origin main
git checkout -b feature/<short-name>
# ...write code...
git add <your files>
git commit -m "Verb-first message"
git push -u origin feature/<short-name>
```

Open a PR into `main`, write `Closes #<issue-number>`, attach a screenshot, request the reviewer from PLAN.md. Reviewer: leave at least one comment, then Approve. Merge, delete the branch, move the card to Done.

## 4. Suggested commit split (5+ meaningful commits each)

| Member | Files to commit (split into separate commits) |
|---|---|
| Nonsol | Dockerfile; docker-compose.yml; .env.example + .gitignore; PLAN.md; includes/header.php; includes/footer.php; index.php |
| Mulles | init.sql (tables); init.sql (seed data); config/db.php; categories/index.php (add form); categories/index.php (list with book count) |
| Nanoz | includes/book_form.php; books/add.php (form); books/add.php (insert query); books/list.php (table); books/list.php (search); books/list.php (category filter) |
| Napa | books/edit.php (load book); books/edit.php (update query); books/delete.php; assets/js/app.js (confirm); validation fixes in add/edit |
| Navea | CSS base + header; CSS tables; CSS forms; responsive rules; README sections; screenshots; QA bug fixes |

Tip: for files that are already complete in this starter, you can build them up in stages (first the basic version, then the next part) so each commit is real, meaningful work you understand and can explain during the check.

## 5. Required merge-conflict exercise (Mulles and Nanoz, Dec 14)

1. Mulles: `git checkout main && git pull origin main && git checkout -b feature/title-mulles`. Change the `<h1>` line in `src/index.php` (for example to `Library Book Records`). Commit, push, open PR.
2. Nanoz: from the same `main`, `git checkout -b feature/title-nanoz`. Change the SAME `<h1>` line to something else (for example `Our Book Catalog`). Commit, push, open PR.
3. Nonsol reviews and merges Mulles's PR first. Nanoz's PR now shows a conflict.
4. Nanoz resolves it locally:

```bash
git checkout feature/title-nanoz
git pull origin main
# open src/index.php, keep the correct line, delete <<<<<<< ======= >>>>>>> markers
git add src/index.php
git commit -m "Resolve merge conflict in index.php"
git push
```

5. Take screenshots of (a) the conflict markers and (b) the resolved file / PR, and add them to README under "Merge Conflict Log".

## 6. Before the lab check

- [ ] Instructor is a collaborator; repo link submitted
- [ ] `main` protected (PR + 1 approval)
- [ ] Every Issue has an assignee; board cards moved through all columns
- [ ] Each member: 5+ commits, 1+ PR opened, 1+ PR reviewed
- [ ] Conflict documented in README
- [ ] `cp .env.example .env && docker compose up -d --build` works on a clean clone
- [ ] No `.env` or real passwords committed (`git ls-files | grep .env` should show only `.env.example`)
- [ ] Everything is pushed to GitHub before the lab starts
- [ ] Everyone can explain their own code and run branch / commit / push / PR on the spot
