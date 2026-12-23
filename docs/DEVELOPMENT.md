# Development environment

This guide documents the development environment and the initial administrator access setup. The owner has confirmed that the Codespaces browser preview opens; implement later Prompt 5 sections only when authorized to continue.

## Current repository and branch status

The current checkout is `bizcoreCMS/app`, which GitHub reports as **public**. The requested `bizcoreCMS/bizcore` repository does not currently exist. A local `development` branch has been created for this work; no remote repository was created or changed, and nothing was pushed. Before any push, the owner must decide whether to create a separate private `bizcore` repository or change the current repository's name and visibility. Never push directly to `main`.

## Accounts and free limits

Free limits and prices below were checked against the linked official pages on December 22, 2026. Providers can change them; recheck before enabling billing.

### GitHub, Copilot Free, and Codespaces

1. Create an account at [github.com/signup](https://github.com/signup) with the owner's email address.
2. Verify the email using the message GitHub sends, then sign in and enable two-factor authentication under **Profile picture → Settings → Password and authentication**.
3. Enable Copilot Free from [github.com/features/copilot/plans](https://github.com/features/copilot/plans) by choosing **Free / Get started**. Confirm **Settings → Copilot** shows the Free plan. The current plan includes 2,000 code completions per month and limited chat/agent use; the page does not promise an unlimited chat quota. No paid Copilot subscription is needed for this setup.
4. Codespaces is available on a personal GitHub Free account. Its included monthly quota is [120 core-hours and 15 GB-month of storage](https://docs.github.com/en/billing/concepts/product-billing/github-codespaces). At the 2-core size, 120 core-hours is up to 60 active hours; a 4-core machine uses the allowance twice as fast. Storage continues accruing while stopped codespaces exist, so delete codespaces that are no longer needed.
5. [GitHub Free](https://github.com/pricing) currently includes 2,000 Actions minutes per month for private repositories. Standard runners for public repositories are free. Free includes 500 MB of GitHub Packages storage; Actions artifacts/caches have separate storage accounting and should be kept small. See [Actions billing](https://docs.github.com/en/billing/concepts/product-billing/github-actions).
6. Before creating or enabling metered usage, open **Profile picture → Settings → Billing & licensing → Budgets and alerts**. Select the owner account and set the budgets for **Codespaces**, **Actions**, and any Copilot/GitHub AI usage to **$0** (or confirm the Free account's $0 spending limit). Keep additional paid usage disabled. A zero budget prevents overage; once the free quota is exhausted, pause work until the monthly reset instead of raising it.
7. Set an idle timeout under **Settings → Codespaces → Default idle timeout**. The default is 30 minutes ([timeout details](https://docs.github.com/en/codespaces/setting-your-user-preferences/setting-your-timeout-period-for-github-codespaces)). Stop a running codespace using **Code → Codespaces → Stop** or the Codespaces menu in VS Code. To resume, select the existing codespace from the same menu. A stopped codespace preserves its files but still occupies storage; deleting it removes its stored environment.

### GitHub repository, Issues, Actions, and branch protection

The project requires a **private** repository named `bizcore`, with `main` for production and `development` for integration. The current remote is a different, public repository; resolve that ownership/visibility choice before pushing this work.

When the owner is ready:

1. On GitHub select **New repository**, choose the correct owner, enter `bizcore`, select **Private**, and create it without initializing a second README.
2. Enable **Issues** and **Actions** from the repository's **Settings → General → Features**. Keep workflow permissions read-only unless a workflow specifically needs more.
3. Ensure `main` is the default production branch. Create `development` from `main`; use `feature/<name>` for new work and `fix/<name>` for bug fixes. Open pull requests to `development`; promote to `main` only with owner approval. Use the pull-request checklist and CI checks while no branch rule is active.
4. Private-repository branch rules/rulesets require a paid plan. GitHub currently lists **GitHub Team at US$4 per user/month** on [its pricing page](https://github.com/pricing), with repository rules included. See the [protected-branches documentation](https://docs.github.com/en/repositories/configuring-branches-and-merges-in-your-repository/managing-protected-branches/about-protected-branches). Do not upgrade or enable a paid plan until the owner decides. Until then, never push directly to `main`; CI is an automated check, not a server-enforced protection rule.

### Cloudflare and R2

1. Sign up at [dash.cloudflare.com/sign-up](https://dash.cloudflare.com/sign-up), verify the owner's email, enable two-factor authentication, and add the domain only if the owner controls its registration.
2. For DNS, choose **Add a site**, select the Free plan, review/import the DNS records, and copy the assigned nameservers. At the domain registrar (currently GoDaddy only if that is where the domain is registered), replace nameservers with Cloudflare's; wait until Cloudflare reports the zone **Active** before changing production records.
3. Open **Storage & databases → R2 object storage**, enable R2, and create private buckets for application storage and app assets. Do not make either bucket public. R2's current [Standard free tier](https://developers.cloudflare.com/r2/pricing/) includes 10 GB-month, 1 million Class A requests, 10 million Class B requests per month, and free internet egress. Infrequent Access is not covered by that free tier. Usage beyond the free tier is billable; review the Cloudflare billing page and do not enable paid use without owner approval.
4. For application access, open **R2 → Manage R2 API tokens → Create API token**. Restrict it to the two required buckets and the minimum object read/write permissions; do not use an account-wide API token. Save the access key, secret, account ID, endpoint, and bucket names as owner-managed Codespaces secrets only when the Storage feature is being built.

### Resend

1. Create an account at [resend.com/signup](https://resend.com/signup) and verify the owner's email.
2. Open **Domains → Add domain**, enter a domain the owner controls, and publish Resend's SPF/DKIM records in Cloudflare DNS. Wait for the domain to verify before sending to real recipients.
3. Open **API Keys → Create API Key**. Use a key restricted to sending for this project; store it in Codespaces secrets or the deployment environment, never in Git.
4. The current [free transactional-email plan](https://resend.com/pricing) includes 3,000 emails/month, capped at 100/day. The Free plan stops at its quota rather than charging an overage.

### Stripe — test mode only

1. Create the business account at [dashboard.stripe.com/register](https://dashboard.stripe.com/register); verify the owner's email.
2. Use the Dashboard account/environment picker to create or select a **Sandbox**. Keep all development work in the sandbox/test environment. Do not activate live payments or enter real card details.
3. In the sandbox, open **Developers → API keys** and use only the test publishable and secret keys (`pk_test_…` and `sk_test_…`). Create a separate test webhook endpoint/secret when webhook work begins.
4. Use Stripe's documented [test payment methods](https://docs.stripe.com/testing) (for example, `pm_card_visa` in server-side tests). Test transactions do not move funds. Stripe's production processing fees do not apply to sandbox test transactions.

### AI provider

No AI provider account is needed for Part A. Choose one only when Prompt 4 requires an AI feature; do not create an account, add a payment method, or place a real API key in Codespaces yet.

## Codespaces lifecycle

1. After the owner has the private `bizcore` repository and `development` branch, open that branch on GitHub and select **Code → Codespaces → Create codespace on development**. The committed `.devcontainer` configuration builds PHP 8.4, Composer, the Laravel CLI, Node.js LTS, and MariaDB.
2. Wait for the post-create setup to finish. It installs dependencies, generates a local app key, and runs migrations against the private Codespaces MariaDB service.
3. In the Codespaces terminal, initialize the system administrator roles and provision the first Super Admin:

   ```bash
   php artisan db:seed --class=AdminAccessSeeder
   php artisan admin:create-super-admin
   ```

   Enter the account name and email, then enter a strong password twice at the hidden prompts. Keep the password in the owner's password manager. The command will refuse to provision another account while an active Super Admin exists.

4. Build the frontend and start the local server:

   ```bash
   npm run build
   php artisan serve --host=0.0.0.0 --port=8000
   ```

5. Open **Ports**, find port 8000, and select **Open in Browser**. Keep the port private; do not make the development preview public.
6. Stop the codespace when finished. Resuming the same stopped codespace restores its files and database volume. Remove unused codespaces to reclaim storage.

## Laravel and host compatibility

Laravel 13 is the current major release checked for this setup ([release notes and support policy](https://laravel.com/docs/13.x/releases)). It requires PHP 8.3 or newer and supports PHP 8.3–8.6; this configuration uses PHP 8.4. GoDaddy compatibility is **not verified** because the hosting product/account is unknown. Before production planning, confirm the selected GoDaddy plan provides PHP 8.3+, Composer-compatible deployment, the required PHP extensions (including `pdo_mysql`, `mbstring`, `openssl`, `curl`, `fileinfo`, `xml`, and `ctype`), a supported MySQL/MariaDB version, writable Laravel storage/cache directories, and a way to point the web root at Laravel's `public` directory. If any are unavailable, do not deploy Laravel 13 to that plan.

## Evaluated libraries

| Library | Part A decision |
|---|---|
| Laravel starter kit | Not used for Prompt 5 section 1; Fortify provides the authentication backend without adding a starter-kit UI. |
| Spatie Permission / Activitylog | Deferred until the relevant permission and audit features are built. |
| Sanctum / Cashier | Deferred until API authentication and billing are built. |
| FullCalendar / Tiptap | Deferred until Calendar or WordHub is built. |
| Commercial spreadsheet component | Deferred until Spreadsheets is built; verify commercial license and total cost first. |
| Laravel Reverb | Deferred until a selected host is confirmed to support persistent WebSocket processes. |
| Redis | Not included; the current foundation does not require it. |

This foundation uses Blade, Livewire, Livewire's bundled Alpine.js, Tailwind CSS, JavaScript, HTML, CSS, Vite, and Bootstrap Icons. Packages for other features should be added only when those features are built.

### Prompt 5, section 1 authentication package review

Laravel Fortify v1.45.0 was selected for the admin login and TOTP backend. It is MIT-licensed and its stable release supports PHP 8.2+ and Laravel 12/13. The signed v1.45.0 release was published December 8, 2026. It includes fixes for Fortify advisories GHSA-j2hx-42rj-gx4f and GHSA-72pr-vgpx-x986; `composer audit` reported no advisories for the resolved dependency set.

Fortify brings `pragmarx/google2fa` v9.1.0 (MIT; PHP 8 compatible, 9.x supported for security fixes), `bacon/bacon-qr-code` v3.1.1 (BSD-2-Clause; PHP 8.1+), and `laravel/passkeys` v0.3.1 (MIT; Laravel 12/13 compatible). Passkeys are a Fortify dependency and will not be enabled as an application feature in this section.
