# BIZCORE

**Everything You Need. One Hub.**

BIZCORE is an all-in-one SaaS workspace for AI assistance, messaging, scheduling, documents, storage, and apps.

> **Status:** The owner confirmed the Codespaces preview opens. Admin access and roles are implemented. Prompt 2 section 1 establishes the shared design system; later sections remain pending the owner's instruction to continue.

## Features planned

| Area | Planned capabilities |
|---|---|
| Assistant | Research, writing, file help, and organization |
| Messenger | Direct, team, and group conversations |
| Calendar | Personal and team calendars, reminders, and recurring events |
| Contacts | Contact records, groups, tags, import, and export |
| WordHub | Documents, version history, PDF, and DOCX export |
| Notes | Rich text, checklists, and attachments |
| Spreadsheets | Workbooks, formulas, sorting, filtering, import, and export |
| Storage | Private cloud storage, sharing, and permissions |
| Apps / AppZone | Installed apps and app marketplace |
| MemberHub | Shared team workspace with seats and access controls |
| Administration | Members, billing, security, and system health |

## Initial plan requirements

These approved starting values are product requirements, not configured billing or seeded database records. The catalog requirements and billing rules are documented in [docs/PLANS.md](docs/PLANS.md).

| Plan | Monthly | Yearly | Assistant per month | Storage | Team seats | White label | Support | Paid app downloads |
|---|---:|---:|---:|---:|---:|---|---|---|
| Free Trial (30 days) | $0 | n/a | 10 MB | 5 GB | 0 | No | Limited | No |
| Starter | $9.99 | $99.99 | 50 MB | 20 GB | 1 | No | Limited | Yes |
| Standard | $19.99 | $199.99 | 100 MB | 50 GB | 3 | No | 24 hour | Yes |
| Pro | $29.99 | $299.99 | 150 MB | 100 GB | 5 | Yes | 24 hour | Yes |
| Executive | $49.99 | $499.99 | 250 MB | 250 GB | 10 | Yes | 24 hour | Yes |
| Corporate PRO | $99.99 | $999.99 | 500 MB | 500 GB | 25 | Yes | 24 hour | Yes |

24-hour support means a first reply within 24 hours. Paid apps are charged separately from a plan.

### Proposed recurring add-ons

| Team seats (Standard and up) | Assistant | Storage |
|---|---|---|
| +5: $14.99/mo or $149.90/yr | +10 MB: $1.99/mo or $19.90/yr | +10 GB: $1.99/mo or $19.90/yr |
| +10: $24.99/mo or $249.90/yr | +25 MB: $3.99/mo or $39.90/yr | +25 GB: $3.99/mo or $39.90/yr |
| +15: $34.99/mo or $349.90/yr | +50 MB: $6.99/mo or $69.90/yr | +50 GB: $6.99/mo or $69.90/yr |
| +25: $49.99/mo or $499.90/yr | +100 MB: $12.99/mo or $129.90/yr | +100 GB: $12.99/mo or $129.90/yr |
| | +250 MB: $29.99/mo or $299.90/yr | +250 GB: $29.99/mo or $299.90/yr |

## Technology

- **Backend:** Laravel 13, PHP 8.3 or newer
- **Frontend:** Blade, Livewire, Alpine.js, Tailwind CSS, JavaScript, HTML5, CSS3, and Vite
- **Icons:** Bootstrap Icons
- **Database:** MariaDB in Codespaces; MySQL in CI
- **Development:** GitHub Codespaces
- **Planned integrations:** Cloudflare R2, Resend, and Stripe (test mode only)

## Design system

The shared Blade components live under `resources/views/components/ui`. They cover buttons, cards, forms and fields, dialogs, dropdowns, tables, tabs, navigation, notifications, tooltips, badges, app icons, loading, empty, and error states. The site supports light, dark, and system themes with visible keyboard focus, responsive layouts, and reduced-motion support. The theme preview stores a manual choice in the current browser; account-wide appearance settings are reserved for the settings section.

## Start development

1. Create or select the owner's private `bizcore` repository and create the `development` branch. The current checkout remote is a different public repository; see [Development environment](docs/DEVELOPMENT.md#current-repository-and-branch-status) before pushing.
2. Open the `development` branch on GitHub and select **Code → Codespaces → Create codespace**.
3. Wait for the devcontainer setup to finish. On first setup, initialize the administrator roles and create the first Super Admin:

   ```bash
   php artisan db:seed --class=AdminAccessSeeder
   php artisan admin:create-super-admin
   npm run build
   php artisan serve --host=0.0.0.0 --port=8000
   ```

   The provisioning command prompts for the account name and email and asks for the password twice without displaying it. Sign in at `/admin`, then complete the required authenticator setup and save the recovery codes. Do not run the provisioning command again if an active Super Admin already exists.

4. In the Codespaces **Ports** tab, open port 8000 in the browser. Stop the codespace when finished to conserve compute hours; delete unused codespaces to reclaim storage.

For manual setup, account creation, free-tier limits, and integration configuration, see [docs/DEVELOPMENT.md](docs/DEVELOPMENT.md) and [docs/INTEGRATIONS.md](docs/INTEGRATIONS.md).

## Quality checks

```bash
php artisan test
vendor/bin/pint --test
vendor/bin/phpstan analyse --no-progress
npm run lint
npm run format:check
npm run build
```

GitHub Actions runs these checks for every pull request targeting `development` or `main`.

## Branches and pull requests

| Branch | Purpose |
|---|---|
| `main` | Production |
| `development` | Integration and testing |
| `feature/<name>` | New feature |
| `fix/<name>` | Bug fix |

Open pull requests to `development`. Do not push directly to `main`; merging into `main` requires owner approval. Private-repository branch protection requires a paid GitHub plan; see the current price and the owner's decision in [docs/DEVELOPMENT.md](docs/DEVELOPMENT.md#github-repository-issues-actions-and-branch-protection).

## Security

- Never commit `.env`, API keys, passwords, or other secrets. `.env.example` contains placeholders only.
- Use test-mode Stripe credentials only during development.
- Report vulnerabilities privately using the repository's **Security → Report a vulnerability** flow.
- See [the security policy](.github/SECURITY.md).

## License

Copyright (c) 2026 BIZCORE. All rights reserved.
