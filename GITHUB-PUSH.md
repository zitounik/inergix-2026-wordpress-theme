# Push this folder to GitHub

This folder is already a local Git repository with an initial commit on `main`.

## 1. Create the repository on GitHub

Create a **new empty repository** (no README, no .gitignore) on your account, for example:

- Name: `inergix-2026`
- Visibility: your choice (Private recommended)

## 2. Add the remote and push

Replace `<USER>` and `<REPO>` with your GitHub username and repository name:

```bash
git remote add origin https://github.com/<USER>/<REPO>.git
git branch -M main
git push -u origin main
```

If you use SSH instead of HTTPS:

```bash
git remote add origin git@github.com:<USER>/<REPO>.git
git push -u origin main
```

## 3. Commit identity

The initial commit uses a neutral local identity:

```text
INERGIX <inergix@users.noreply.github.com>
```

To use your own identity for future commits:

```bash
git config user.name "Your Name"
git config user.email "you@example.com"
```

## What is included

Only theme code: page templates, template parts, `inc/`, CSS, JS and WooCommerce overrides.

## What is NOT included

- WordPress core and plugins
- Uploads / media library
- Database dump
- `wp-config.php`, credentials or secrets

The full local backup (database + files) is in `../backup-site-local/` and must stay private.
