# School LMS

School LMS is a PHP and MySQL application for managing school users, classes, learner enrollment, attendance, and term reports.

## Requirements

- PHP 8.1 or later with PDO MySQL and Fileinfo enabled
- MySQL 8.0 or a compatible MariaDB release
- A web server configured to serve this project over HTTPS in production

## Local setup

1. Create the application database and import [`database.sql`](database.sql) with a setup account that can create tables. Create a separate runtime account with only the permissions the app needs to read and update its tables.
2. Set these environment variables for the PHP process:
   - `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`
   - `APP_ENV=development`
   - `APP_URL`, if the app is not served from the detected local URL
   - `MAIL_FROM`, a valid sender address; configure PHP's mail transport to deliver outbound email
3. Configure the web server's document root to this project and open `APP_URL` in a browser.
4. Create the first administrator and headteacher accounts through a trusted, private provisioning process. Store passwords only as `password_hash()` hashes; do not use default credentials or expose a provisioning script over the web.
5. Register teachers through the registration page. Teachers must verify the emailed code before they can log in, then an administrator can approve their accounts. For an existing database, apply [`_add_email_verification.sql`](_add_email_verification.sql) once before deploying this version.

Before entering reports, configure the school's academic terms and subjects in the `terms` and `subjects` tables; the application currently has no screens for managing those records.

For production, set `APP_ENV=production`, `APP_URL` to the canonical HTTPS URL, and non-empty database credentials. Keep secrets in the hosting environment, not in this repository. Back up the database and uploaded photos, restrict database privileges, and configure the web server to deny script execution in `assets/uploads` and access to `.git`, `.env*`, and `database.sql`. The included `.htaccess` applies to Apache when `AllowOverride` permits it (and uses `mod_rewrite` to block `.git`); Nginx deployments must configure equivalent restrictions in the server block.

The project has not yet been validated against a live MySQL server or production web-server configuration. Complete the deployment checks in the target environment before publishing.

## Process model

The project uses an **iterative and incremental process with Scrum-inspired three-week iterations**. It adapts Scrum practices for a solo contributor; it does not claim to follow the complete Scrum framework. Each iteration sets a goal, selects prioritized and understood backlog items, implements and tests them against acceptance criteria, and ends with a review and reflection. Incomplete work is recorded and reprioritized rather than treated as complete.

Requirements are refined with stakeholder feedback: capture findings and unresolved questions, prioritize proposed work in the backlog, and define testable acceptance criteria before selecting items for an iteration. Update affected requirements and documentation when decisions change. The requirements remain drafts until validated with stakeholders.

- [Process model and requirements workflow](docs/02-process-model/process-model.md)
- [Requirements elicitation notes](docs/03-requirements/elicitation-notes.md)
- [Feature requirements](docs/03-requirements/feature-requirements.md)
- [Software requirements specification](docs/03-requirements/software-requirements-specification.md)

## Documentation

The proposal, process-model, requirements, and UML documentation are in place. The UML diagrams are drafts and should be updated as requirements are validated.

- `docs/01-proposal/`
  - [proposal.md](docs/01-proposal/proposal.md)
- `docs/02-process-model/`
  - [process-model.md](docs/02-process-model/process-model.md)
- `docs/03-requirements/`
  - [elicitation-notes.md](docs/03-requirements/elicitation-notes.md)
  - [feature-requirements.md](docs/03-requirements/feature-requirements.md)
  - [software-requirements-specification.md](docs/03-requirements/software-requirements-specification.md)
- `docs/04-uml/`
  - [README.md](docs/04-uml/README.md)
  - [domain-model.puml](docs/04-uml/domain-model.puml)
  - [domain-model.svg](docs/04-uml/domain-model.svg)
  - [submission-sequence.puml](docs/04-uml/submission-sequence.puml)
  - [submission-sequence.svg](docs/04-uml/submission-sequence.svg)
  - [use-cases.puml](docs/04-uml/use-cases.puml)
  - [use-cases.svg](docs/04-uml/use-cases.svg)
