# Rolesdesk

Rolesdesk grants a role to a person and records who granted it.

![List of User Roles Manager records in Rolesdesk](docs/screenshots/list.svg)

![New Roles form in Rolesdesk](docs/screenshots/form.svg)

![Pocket view of Rolesdesk](docs/screenshots/pocket.svg)

Rolesdesk is the User Roles Manager for a person in Chattogram. The only working list in the admin is **Roles**. Records live in `role_grants`. The public page says what the product is. The admin is where the records are typed.

## Who opens this

Someone reaches for Rolesdesk when they need person written down before the day moves on. Rolesdesk grants a role to a person and records who granted it. The city on the home page is Chattogram because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Roles, and add a row. Each row is one user roles manager entry. There is no second product hiding in the menu.

## Screens

The three pictures at the top are the Rolesdesk screens, not a shared mock. The list shows saved rows. The form shows a new roles entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Person, Role, Granted by, Date.

## Columns on the record

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Person | `person` | string | free value |
| Role | `role` | string | free value |
| Granted by | `granted_by` | string | free value |
| Date | `on_date` | date | free value |

- **Person** (`person`) is the string a person fills when they are working in Rolesdesk. On the Roles screen it is not optional decoration. Example: Person 1.
- **Role** (`role`) is the string a person fills when they are working in Rolesdesk. On the Roles screen it is not optional decoration. Example: Role 1.
- **Granted by** (`granted_by`) is the string a person fills when they are working in Rolesdesk. On the Roles screen it is not optional decoration. Example: Granted by 1.
- **Date** (`on_date`) is the date a person fills when they are working in Rolesdesk. On the Roles screen it is not optional decoration. Example: 2026-12-02.

## Sample entries

| Person | Role | Granted by | Date |
| --- | --- | --- | --- |
| Person 1 | Role 1 | Granted by 1 | 2026-12-02 |
| Person 2 | Role 2 | Granted by 2 | 2026-12-03 |
| Person 3 | Role 3 | Granted by 3 | 2026-12-04 |

Read the first row as a real entry a person in Chattogram would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## Daily use

1. Open `/admin` and sign in.
2. The dashboard counts how many roles rows exist.
3. Open **Roles**.
4. Create a row. Start with **Person**.
5. Fill Role, Granted by, Date.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Boundaries

Rolesdesk does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on user roles manager.

## Later

- Export the `role_grants` table when a person asks for their own copy.
- Remind Chattogram users the day before a dated **Role** falls due.
- Let two people share one Rolesdesk login without overwriting each other's last edit.
- Add a quiet weekly email that lists open roles rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

