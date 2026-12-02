
# SMCC GradeTrack – Contribution Guidelines

## 1. Purpose

This document explains how team members contribute to the SMCC GradeTrack project using Git and GitHub. It establishes rules for teamwork, branching, commit messages, and pull requests.

## 2. Team Collaboration

The development team consists of:

1. Aldouz Rad M. Ramilo
2. Princess Ann Cahilig
3. Princess Vasquez
4. Sabiena Alvar

All team members are expected to:
- Participate in assigned development tasks.
- Commit and push their own contributions.
- Communicate before modifying shared files.
- Review other members' code.
- Follow the project's STYLE_GUIDE.md.

## 3. Branching Strategy

The project uses the following branches:

| Branch | Purpose |
|---|---|
| `main` | Stable and reviewed project version. |
| `feature/feature-name` | Development of new features. |
| `fix/issue-name` | Bug fixes and corrections. |
| `docs/document-name` | Documentation changes. |

Examples:

- `feature/academic-year-management`
- `feature/user-management`
- `feature/grade-encoding`
- `fix/login-validation`
- `docs/project-documentation`

Feature development must be done on separate branches instead of directly on `main`.

## 4. Creating a Feature Branch

Before starting a task, update the local main branch:

```bash
git checkout main
git pull origin main
```

Create a new feature branch:

```bash
git checkout -b feature/feature-name
```

Replace `feature-name` with the assigned task.

## 5. Commit Message Convention

Use clear and descriptive commit messages.

| Prefix | Purpose | Example |
|---|---|---|
| `feat:` | New feature | `feat: add academic year management` |
| `fix:` | Bug fix | `fix: correct login validation` |
| `docs:` | Documentation | `docs: update project README` |
| `style:` | Formatting changes | `style: improve dashboard layout` |
| `refactor:` | Code improvement | `refactor: organize user controller` |
| `test:` | Testing changes | `test: add validation tests` |

Example:

```bash
git add .
git commit -m "feat: add academic year management"
```

Avoid unclear messages such as `update`, `changes`, or `final`.

## 6. Pushing Changes

Push the feature branch to GitHub:

```bash
git push -u origin feature/feature-name
```

Each team member should push their assigned work to the appropriate branch.

## 7. Pull Request Process

1. Open the SMCC GradeTrack GitHub repository.
2. Click the Pull requests tab.
3. Select New pull request.
4. Set `main` as the base branch.
5. Select your feature branch as the compare branch.
6. Write a descriptive title and summary.
7. Submit the pull request.
8. Request another team member to review the changes.
9. Address review comments when necessary.
10. Merge the pull request after approval.

At least two feature branches must be reviewed and merged into `main` for the laboratory requirement.

## 8. Code Review Requirements

Before approving a pull request, reviewers must verify that:

- Code follows the STYLE_GUIDE.md.
- Changes meet the assigned requirements.
- No unnecessary files are included.
- No passwords or sensitive information are committed.
- The application still works correctly.
- Appropriate comments and documentation are included.

Use PEER_REVIEW_CHECKLIST.md during code reviews.

## 9. Updating a Feature Branch

Before merging, update your feature branch with the latest changes from `main` when necessary:

```bash
git checkout main
git pull origin main
git checkout feature/feature-name
git merge main
```

Resolve merge conflicts and test the changes before pushing again.

## 10. Important Rules

- Do not push unfinished work directly to `main`.
- Never commit `.env` or other sensitive files.
- Do not overwrite another member's work without communication.
- Keep commits meaningful and focused.
- Review and test changes before merging.
- Maintain communication with the development team.

## 11. Contribution Goal

All four team members should contribute meaningful code, documentation, testing, or code review activities. Contributions must be reflected in actual Git commits and pull requests.
