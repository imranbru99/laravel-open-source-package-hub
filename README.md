<div align="center">

# Imran Dev BD · Laravel Package Hub

**Find a package, check its requirements, and trace its maintenance history back to GitHub and Packagist.**

[Explore the catalog](#package-catalog) · [See the workflow](#from-a-business-request-to-a-technical-decision) · [Estimate time saved](#how-much-time-could-your-team-save) · [Run locally](#run-locally)

</div>

![Imran Dev BD homepage with a Laravel package directory, search field and links to documentation and source](docs/images/home.png)

A client needs multilingual invoices. Your team needs to decide whether an existing PHP package can handle the job. Start with a search for **Unicode**, check the package requirements against the client’s stack, and take the source link into your technical review.

This self-hosted Laravel application brings the **imrandevbd** catalog, repository documentation, releases, open issues and activity data together. Maintainers update their repositories. The hub refreshes its public pages from those sources.

> **Project status** — Working local application under active development. The screenshots show real local data from December 17, 2026. Package availability, versions and counts change over time. See [current limitations](#current-limitations) before planning a deployment.

## From a business request to a technical decision

| Who | What to do in the hub | What you can take back to the team |
|---|---|---|
| Agency lead | Search for a client requirement, then open the candidate package and its source | A shortlist for a build-or-reuse discussion before quoting work |
| Engineering lead | Compare declared PHP and framework constraints with the target application | A list of compatibility questions to test before committing to a dependency |
| Developer | Read the repository guide, copy the Composer command when available and follow the source link | A starting point for a proof of concept in a disposable Laravel app |
| Support engineer | Link directly to a package guide or release entry | A reusable answer to a recurring setup or upgrade question |
| Maintainer | Review feedback, publish an article and check failed refreshes | A way to prioritize documentation fixes and keep readers informed |
| Product manager | Follow releases through RSS and review open milestones | A change digest for planning discussions |
| Contributor | Find a public issue, inspect the repository and discuss a focused fix | A concrete starting point for a pull request |

### Check fit before spending time on integration

The package overview puts the install command beside the latest stable version detected on Packagist and its declared requirements. When a stable release is unavailable, the page directs readers to the repository. Check the exact version in your project before adopting it.

[![Laravel AI Hub overview showing the Composer copy button, release version, dependency constraints and source links](docs/images/package.png)](https://packagist.org/packages/imrandevbd/laravel-ai-hub)

### Give developers a guide they can share

Press **/** to focus search on the directory. Search package names and README text, open **Documentation**, then send a teammate the package URL. The reader supports heading links, syntax highlighting for selected languages and helpfulness votes.

<details>
<summary><strong>Preview the Tarikh documentation reader</strong></summary>

![Tarikh repository README rendered inside the hub with navigation for the overview, documentation, examples, releases and upstream sources](docs/images/guide.png)

The text is supplied by the upstream repository. Its feature and performance claims have not been independently benchmarked by the hub.

</details>

### Check the evidence behind a number

Each available value links to its source and shows the UTC observation time. A failed refresh keeps the last successful value. Observations older than 48 hours are marked **Stale**. Missing data reads **Not available**. The admin panel has no metric entry or override field.

![Metrics dashboard showing per-package Packagist download counts alongside their source and UTC timestamps](docs/images/metrics.png)

| Source | Values displayed | How to use them |
|---|---|---|
| [Packagist](https://packagist.org/packages/imrandevbd/) | Total, monthly and daily downloads, plus dependents | Investigate distribution and downstream usage. Repeat installs can contribute to download totals. |
| [GitHub](https://github.com/imranbru99) | Repository stars and forks | Follow community interest and inspect the repository for maintenance activity. |

The [sync implementation](hub/app/Jobs/SyncPackage.php) stores source observations directly. Downloads cannot tell you how many businesses use a package. Stars cannot establish security or compatibility.

## How much time could your team save?

The best place to look for savings is **repeated work**. Measure the same task with your current process and with the hub. Include time spent verifying the answer in both measurements.

| Recurring task | Manual steps the hub can reduce | Unit to time |
|---|---|---|
| Screen dependencies | Find repositories, locate Composer metadata and collect links | One candidate reviewed |
| Answer setup questions | Locate the right README and reconstruct the answer | One support request resolved |
| Prepare a maintenance report | Open each source, copy counts and record dates | One report delivered |
| Publish documentation changes | Copy repository edits into a separate website | One change visible to readers |
| Review releases | Visit repositories individually to find recent updates | One release review completed |

**Calculate your monthly return**

~~~text
Hours saved per task type = (minutes before − minutes with hub) × monthly repetitions ÷ 60
Net hours saved           = sum of hours saved − monthly hub maintenance hours
Net monthly value         = net hours saved × hourly labor cost − monthly hosting cost
Payback period in months  = one-time setup cost ÷ positive net monthly value
~~~

Use the same currency throughout. Count each activity once, include failed searches and allow for setup and maintenance. If net monthly value is zero or negative, the calculation does not show a payback. No customer time savings or financial returns have been measured for this project.

## Package catalog

These are separate Composer packages. The hub indexes them without installing them into your application. Follow each repository link to review its license, supported versions and tests.

| Business need | Repository | Question to test in your project |
|---|---|---|
| Regional dates and calendars | [Tarikh](https://github.com/imranbru99/tarikh) | Do dates display correctly in the locales your customers use? |
| Application performance | [Drutogoti](https://github.com/imranbru99/laravel-speed-optimization-drutogoti) | Can the team identify slow requests in a representative workload? |
| Internal operations | [Laravel Admin Panel](https://github.com/imranbru99/laravel-admin-panel) | How much of the back office can use shared CRUD screens? |
| E-commerce listings | [Laravel AI Catalog](https://github.com/imranbru99/laravel-ai-catalog) | Can staff review generated product copy before publishing? |
| AI integrations | [Laravel AI Hub](https://github.com/imranbru99/laravel-ai-hub) | Which providers meet your data-handling and cost requirements? |
| Document intake | [Laravel AI OCR](https://github.com/imranbru99/laravel-ai-ocr) | Which fields still need review on representative documents? |
| Workforce attendance | [Laravel Attendance Hub](https://github.com/imranbru99/laravel-attendance-hub) | Is your exact device and firmware combination supported? |
| Application planning | [Laravel Blueprint Studio](https://github.com/imranbru99/laravel-blueprint-studio) | Does the generated structure fit your team’s conventions? |
| Filament development | [Laravel Filament Master](https://github.com/imranbru99/laravel-filament-master) | Is the project’s Filament major version compatible? |
| Access management | [Laravel Role Matrix](https://github.com/imranbru99/laravel-role-matrix) | Can each staff role be restricted to its intended actions? |
| Multilingual invoices | [Laravel Unicode PDF](https://github.com/imranbru99/laravel-unicode-pdf) | Do Bangla, mixed scripts and embedded fonts render correctly? |
| Localized websites | [Laravel Universal Slug](https://github.com/imranbru99/laravel-universal-slug) | How are duplicate titles and multilingual URLs handled? |
| Server administration | [Laravel WebShell](https://github.com/imranbru99/laravel-webshell) | Does browser-based server access fit your security policy? |

[Catalog manifest](hub/database/catalog.json) · [Packagist vendor listing](https://packagist.org/packages/list.json?vendor=imrandevbd) · [Dependency audit and exact errors](AUDIT.md)

## Feature guide

| Area | Where to go | Available today |
|---|---|---|
| Discovery | `/`, `/packages` | Package cards, keyword search, keyboard shortcut, light and dark themes |
| Package review | `/packages/{slug}` | Composer copy button for detected stable releases, requirements, metrics and external links |
| Documentation | `/packages/{slug}/docs` | Default-branch README, sanitized Markdown, relative link rewriting, highlighted code and feedback |
| Updates | `/packages/{slug}/releases`, `/changelog`, `/changelog.rss` | GitHub release notes and a feed for RSS readers |
| Activity | `/metrics`, `/metrics/methodology` | Searchable source observations, timestamps and collection rules |
| Community | `/contribute`, `/roadmap` | Open GitHub issues and milestones when available |
| Publishing | `/blog`, `/about`, `/contact` | Articles, maintainer information and a rate-limited contact form with a honeypot |
| Policies | `/security`, `/code-of-conduct`, `/privacy`, `/terms` | Reporting instructions and community policies |
| Discovery tools | `/sitemap.xml`, `/llms.txt` | Machine-readable links to visible packages |
| Operations | `/admin`, `/up` | Filament administration and a Laravel health endpoint |

### Who can change what?

| Catalog action | Editor | Owner |
|---|:---:|:---:|
| Publish blog articles | Yes | Yes |
| Review documentation votes and sync runs | Yes | Yes |
| Read contact messages and action logs | — | Yes |
| Hide or show packages and request a refresh | — | Yes |
| Override source metrics or edit synced README text through the panel | — | — |

Panel users enroll an authenticator app. The owner command creates a new account. Editor provisioning currently requires administrative setup outside the catalog page.

## Run locally

The application lives in [hub/](hub/). Use PHP 8.4 with Composer 2, Node.js 22, npm and SQLite. Enable PHP extensions for PDO SQLite, intl, mbstring, DOM, curl, zip and GD. See the [Composer manifest](hub/composer.json) and [frontend manifest](hub/package.json) for dependency constraints.

From a fresh checkout in a POSIX shell, run the following commands. Preserve any existing environment file and application key.

~~~sh
cd hub
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate
php artisan filament:assets
npm ci
npm run build
php artisan test
~~~

For a full refresh, configure a read-only GitHub token as `GITHUB_TOKEN` in your private `hub/.env`. Anonymous requests can hit GitHub’s rate limit. Never commit credentials.

~~~sh
php artisan catalog:sync --now
php artisan serve
~~~

Open [the local directory](http://127.0.0.1:8000/packages), search for **tarikh** and open its documentation. Visit [local metrics](http://127.0.0.1:8000/metrics) to check the source timestamps.

To manage the catalog, run `php artisan catalog:owner` followed by your email address in a second terminal from `hub/`. Enter a password of at least 16 characters when prompted. Visit [local admin](http://127.0.0.1:8000/admin) to enroll your authenticator.

<details>
<summary><strong>Windows preview, background refresh and deployment</strong></summary>

The prepared Windows workspace includes a [PowerShell launcher](Start-Hub.ps1). After installing dependencies and configuring PHP, run `.\Start-Hub.ps1` from the repository root for [port 8108](http://127.0.0.1:8108). Local PHP paths and credentials are excluded from the repository.

For queued refreshes, run a worker and scheduler in separate terminals from `hub/` with a persistent queue connection. Keep the queue retry interval longer than the worker timeout.

~~~sh
php artisan queue:work --timeout=180 --tries=3
~~~

~~~sh
php artisan schedule:work
~~~

The scheduler queues a refresh every six hours. Use `php artisan catalog:sync` to enqueue one on demand. For GitHub events, set `GITHUB_WEBHOOK_SECRET`, configure the same secret on the repository webhook, and send JSON push, release and issues events to `/hooks/github`. The handler verifies the HMAC signature and checks the repository against the catalog.

The [operations guide](hub/README.md) covers MySQL, Redis, FastPanel, worker supervision and precautions before launch. Serve only the `hub/public` directory.

</details>

## Current limitations

- **Compatibility** — The [preliminary audit](AUDIT.md) found Laravel 13 dependency conflicts for Drutogoti, Laravel Admin Panel and Laravel Attendance Hub. Successful Composer resolution still needs a clean application boot and integration tests.
- **Documentation** — The reader follows the default branch. It may differ from your installed release. The examples route exists, but automated example verification and versioned guides are unfinished.
- **Data completeness** — Issues, milestones and releases currently use the first API page. GitHub throttling can leave gaps. Check the original repository for a complete history.
- **Operations** — Local verification used SQLite. Production deployment, backup restoration, accessibility and performance reviews are outstanding.

## Contribute or report a problem

Start with [progress and priorities](PROGRESS.md) and [open decisions](docs/OPEN-QUESTIONS.md). Useful contributions include reproducing installation failures, testing multilingual documentation, adding API pagination and improving keyboard navigation.

For a hub change, work on a branch, include a focused test, run `php artisan test` and `npm run build` from `hub/`, and describe the result in your pull request. Include the package slug, environment and reproduction steps for bugs. For issues with a specific library, use its repository in the [catalog](#package-catalog).

**Security reports** — Email [me@imrandev.bd](mailto:me@imrandev.bd) privately. Remove tokens, customer records and credentials from logs and screenshots.

**Licensing** — The hub’s [Composer manifest](hub/composer.json) declares MIT. Each indexed package has its own licensing terms. Check the relevant repository before redistribution.

---

## 🤝 Let's Connect & Collaborate

I'm **Imran Ahmed (Imran Dev BD)**, the maintainer of this project. I'm open to **senior remote full-stack roles**, **AI platform architecture contracts**, and **enterprise technical advisory**.

**Time zone** — UTC+6 (Dhaka / Rangpur, Bangladesh). I offer flexible overlap with US, UK, and European business hours.

**Delivery mode** — I work asynchronously across Slack, Discord, Jira, and GitHub and take responsibility for delivery through production.

| Channel | Address / Handle | Quick Action |
|---|---|---|
| 🌐 Primary Portfolio | imrandev.bd | [Visit Site ↗](https://imrandev.bd) |
| 📦 Packagist Packages | packagist.org/packages/imrandevbd/ | [View Packages ↗](https://packagist.org/packages/imrandevbd/) |
| 💼 LinkedIn Profile | linkedin.com/in/imranbru99 | [Connect ↗](https://www.linkedin.com/in/imranbru99/) |
| 🐙 GitHub Profile | github.com/imranbru99 | [Follow ↗](https://github.com/imranbru99) |
| 💬 WhatsApp Direct | +880 1576-918420 | [Chat Now ↗](https://wa.me/8801576918420) |
| 📧 Direct Email | me@imrandev.bd | [Send Email ↗](mailto:me@imrandev.bd) |
| 🐦 X (Twitter) | @imrandev_bd | [Follow ↗](https://x.com/imrandev_bd) |
| 📺 YouTube Tech | @ImranDevBD | [Subscribe ↗](https://www.youtube.com/@ImranDevBD?sub_confirmation=1) |
