# Customercard

Customercard keeps a customer, how they pay, and the promise you still owe them.

![List of Customer Manager records in Customercard](docs/screenshots/list.svg)

![New Customers form in Customercard](docs/screenshots/form.svg)

![Pocket view of Customercard](docs/screenshots/pocket.svg)

Customercard is the Customer Manager for a person in Accra. The only working list in the admin is **Customers**. Records live in `customer_cards`. The public page says what the product is. The admin is where the records are typed.

## Who opens this

Someone reaches for Customercard when they need name written down before the day moves on. Customercard keeps a customer, how they pay, and the promise you still owe them. The city on the home page is Accra because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Customers, and add a row. Each row is one customer manager entry. There is no second product hiding in the menu.

## Screens

The three pictures at the top are the Customercard screens, not a shared mock. The list shows saved rows. The form shows a new customers entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Name, Pays by, Promise still open, Customer since.

## Columns on the record

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Name | `name` | string | free value |
| Pays by | `pays_by` | select | cash, card, transfer |
| Promise still open | `promise` | string | free value |
| Customer since | `since` | date | free value |

- **Name** (`name`) is the string a person fills when they are working in Customercard. On the Customers screen it is not optional decoration. Example: Name 1.
- **Pays by** (`pays_by`) is the select a person fills when they are working in Customercard. On the Customers screen it is not optional decoration. Example: cash.
- **Promise still open** (`promise`) is the string a person fills when they are working in Customercard. On the Customers screen it is not optional decoration. Example: Promise still open 1.
- **Customer since** (`since`) is the date a person fills when they are working in Customercard. On the Customers screen it is not optional decoration. Example: 2026-12-02.

## Sample entries

| Name | Pays by | Promise still open | Customer since |
| --- | --- | --- | --- |
| Name 1 | cash | Promise still open 1 | 2026-12-02 |
| Name 2 | card | Promise still open 2 | 2026-12-03 |
| Name 3 | transfer | Promise still open 3 | 2026-12-04 |

Read the first row as a real entry a person in Accra would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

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
2. The dashboard counts how many customers rows exist.
3. Open **Customers**.
4. Create a row. Start with **Name**.
5. Fill Pays by, Promise still open, Customer since.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Boundaries

Customercard does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on customer manager.

## Later

- Export the `customer_cards` table when a person asks for their own copy.
- Remind Accra users the day before a dated **Pays by** falls due.
- Let two people share one Customercard login without overwriting each other's last edit.
- Add a quiet weekly email that lists open customers rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

