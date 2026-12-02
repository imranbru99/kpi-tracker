# Kpiline

Kpiline tracks a KPI name, the target, the actual, and the week.

![List of KPI Tracker records in Kpiline](docs/screenshots/list.svg)

![New KPIs form in Kpiline](docs/screenshots/form.svg)

![Pocket view of Kpiline](docs/screenshots/pocket.svg)

Kpiline is the KPI Tracker for a person in Kampala. The only working list in the admin is **KPIs**. Records live in `kpi_marks`. The public page says what the product is. The admin is where the records are typed.

## The job

Someone reaches for Kpiline when they need kpi written down before the day moves on. Kpiline tracks a KPI name, the target, the actual, and the week. The city on the home page is Kampala because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open KPIs, and add a row. Each row is one kpi tracker entry. There is no second product hiding in the menu.

## How it looks

The three pictures at the top are the Kpiline screens, not a shared mock. The list shows saved rows. The form shows a new kpis entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: KPI, Week, Target, Actual.

## The form

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| KPI | `kpi` | string | free value |
| Week | `week_of` | date | free value |
| Target | `target` | decimal | free value |
| Actual | `actual` | decimal | free value |

- **KPI** (`kpi`) is the string a person fills when they are working in Kpiline. On the KPIs screen it is not optional decoration. Example: KPI 1.
- **Week** (`week_of`) is the date a person fills when they are working in Kpiline. On the KPIs screen it is not optional decoration. Example: 2026-12-02.
- **Target** (`target`) is the decimal a person fills when they are working in Kpiline. On the KPIs screen it is not optional decoration. Example: 18.50.
- **Actual** (`actual`) is the decimal a person fills when they are working in Kpiline. On the KPIs screen it is not optional decoration. Example: 18.50.

## A worked week

| KPI | Week | Target | Actual |
| --- | --- | --- | --- |
| KPI 1 | 2026-12-02 | 18.50 | 18.50 |
| KPI 2 | 2026-12-03 | 36.50 | 36.50 |
| KPI 3 | 2026-12-04 | 54.50 | 54.50 |

Read the first row as a real entry a person in Kampala would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Bring it up locally

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## The admin hour

1. Open `/admin` and sign in.
2. The dashboard counts how many kpis rows exist.
3. Open **KPIs**.
4. Create a row. Start with **KPI**.
5. Fill Week, Target, Actual.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## What you will not find

Kpiline does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on kpi tracker.

## Road ahead

- Export the `kpi_marks` table when a person asks for their own copy.
- Remind Kampala users the day before a dated **Week** falls due.
- Let two people share one Kpiline login without overwriting each other's last edit.
- Add a quiet weekly email that lists open kpis rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

