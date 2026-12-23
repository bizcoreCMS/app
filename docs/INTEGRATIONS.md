# Integration setup

All credentials are owner-managed. The checked-in `.env.example` contains placeholders only. Never commit a real `.env`, paste a credential into an issue or pull request, or use a production secret in Codespaces.

## Local and Codespaces environment

- Codespaces uses the private MariaDB service named `db` from `.devcontainer/docker-compose.yml`.
- Copy `.env.example` to `.env` for a manual local setup and fill in only local development values. The Codespaces post-create script creates `.env` and sets its local database password.
- The workflow uses a disposable MySQL service and test credentials.
- To add a real service credential later, use **Repository → Settings → Secrets and variables → Codespaces** for development, then select only the appropriate environment/repository access. Use the production host's secret/environment manager in production.
- Rotate a key immediately if it is ever committed or exposed.

## Cloudflare DNS

Add the owner-controlled domain to Cloudflare, choose Free, review imported records, then update nameservers at the registrar. Wait for an **Active** zone. Create only the required web records (normally an apex A/AAAA record and/or `www` CNAME); use the actual GoDaddy server address supplied by the hosting account. Proxy web traffic only after verifying the origin and TLS mode. Email authentication records from Resend must remain DNS-only. Do not guess server IPs or change existing production records without the owner.

## Cloudflare R2

Create two private Standard buckets when storage/app assets are implemented. Record the account-specific R2 endpoint, bucket names, and a least-privilege bucket-scoped token. Do not enable public bucket access or Infrequent Access without an explicit design decision.

`.env.example` names the future settings as `AWS_ACCESS_KEY_ID`, `AWS_SECRET_ACCESS_KEY`, `AWS_DEFAULT_REGION`, `AWS_BUCKET`, and `AWS_ENDPOINT`. Use `auto` for the R2 region and the account's R2 S3 API endpoint. Do not add actual values until the feature is built and the owner has created the token.

## Resend

Verify a sending domain using the exact DNS records Resend provides. Create a restricted API key only when transactional email is implemented. Configure `MAIL_MAILER=resend` and `RESEND_API_KEY` through the secret store at that time. Until then, Laravel uses the `log` mailer and sends no external email.

## Stripe

Create/select a Stripe Sandbox and use only sandbox `pk_test_…`, `sk_test_…`, and `whsec_…` values. Configure them through secret storage when billing is implemented. Never switch Codespaces or CI to live keys. Webhooks must use signature verification and a sandbox webhook secret.

## AI

AI is intentionally unconfigured. When Prompt 4 identifies the provider, select one provider, review its free tier/data policy and billing controls, and add its key as a secret. The `AI_PROVIDER` and `AI_API_KEY` example entries are placeholders, not working configuration.

## GitHub

The repository's CI workflow needs only the default read-only `GITHUB_TOKEN`. It does not need a PAT, Actions secret, cloud credential, or write permission. The repository currently points to public `bizcoreCMS/app`; the owner must decide how to establish the requested private `bizcore` remote before any code is pushed.
