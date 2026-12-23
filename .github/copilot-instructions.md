# BIZCORE Copilot Instructions

- Work only on the requested scope. Part B is blocked until the owner confirms the Codespaces browser preview opens.
- Open feature branches from `development` using `feature/<short-name>`; use `fix/<short-name>` for bugs. Never push directly to `main`.
- Use Laravel conventions, Blade, Livewire, Alpine.js (Livewire's bundled Alpine), Tailwind CSS, JavaScript, and Vite. Do not add React without a feature-specific reason.
- Keep credentials out of source, logs, tests, and pull requests. Use `.env.example` placeholders and owner-managed Codespaces secrets.
- Keep authorization and validation on the server. Do not add plans, migrations, billing behavior, or other Part B features before the owner approves the preview.
- Run the relevant PHPUnit tests, Laravel Pint, Larastan, ESLint, Prettier, and Vite build before proposing a pull request.
