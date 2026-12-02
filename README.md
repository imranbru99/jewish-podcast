# Kehillacast

Kehillacast queues a shiur, the teacher, the text on the table, and the minute where you paused the recording.

![List in Kehillacast](docs/screenshots/list.svg)

![Form in Kehillacast](docs/screenshots/form.svg)

![Pocket view of Kehillacast](docs/screenshots/pocket.svg)

Kehillacast is a Judaism desk for **Jewish Podcast**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Shiurim** and **Households**.

## Why it exists now

Hanukkah 5787 begins at sunset on Friday 4 December 2026 and ends at nightfall on Saturday 12 December 2026. Shabbat falls inside the festival. Candles follow local lighting times, and the work restriction of the festival week applies to Shabbat itself.

In Kehillacast, that week is not a banner. You open **Shiurim** and write **Shiur** while the date is still true. Kehillacast queues a shiur, the teacher, the text on the table, and the minute where you paused the recording.

## Pictures

The three pictures are this product. The list shows saved shiurim rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## The form

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Shiur | `shiur_title` | string | written by the steward |
| Teacher | `teacher_name` | string | written by the steward |
| Text | `text_name` | string | written by the steward |
| Heard | `heard_on` | date | written by the steward |
| Minute | `paused_minute` | int | written by the steward |
| Finished | `finished` | bool | written by the steward |
| Takeaway | `takeaway` | text | written by the steward |

**Shiur.** On the Shiurim form this is the string a steward fills for Kehillacast. A saved example from the seeder looks like: Shiur 1.

**Teacher.** On the Shiurim form this is the string a steward fills for Kehillacast. A saved example from the seeder looks like: Teacher 1.

**Text.** On the Shiurim form this is the string a steward fills for Kehillacast. A saved example from the seeder looks like: Text 1.

**Heard.** On the Shiurim form this is the date a steward fills for Kehillacast. A saved example from the seeder looks like: 2026-12-02.

**Minute.** On the Shiurim form this is the int a steward fills for Kehillacast. A saved example from the seeder looks like: 3.

**Finished.** On the Shiurim form this is the bool a steward fills for Kehillacast. A saved example from the seeder looks like: yes.

**Takeaway.** On the Shiurim form this is the text a steward fills for Kehillacast. A saved example from the seeder looks like: Notes for takeaway on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## Sample entries

| Shiur | Teacher | Text | Heard | Minute | Finished | Takeaway |
| --- | --- | --- | --- | --- | --- | --- |
| Shiur 1 | Teacher 1 | Text 1 | 2026-12-02 | 3 | yes | Notes for takeaway on record 1. |
| Shiur 2 | Teacher 2 | Text 2 | 2026-12-03 | 7 | no | Notes for takeaway on record 2. |
| Shiur 3 | Teacher 3 | Text 3 | 2026-12-04 | 11 | yes | Notes for takeaway on record 3. |

The seeder writes these three rows, plus three people on the households desk, so the admin is not an empty shell the first time you sign in.

## The second desk

**Households** keeps the people around the practice: name, role, shul, a way to reach them, whether they are active, and a short note. Roles for this faith are member, rabbi, gabbai, teacher, guest. A record in Shiurim can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

## Bring it up

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Sign in at `/admin` with `admin@example.com` / `password`. Change that password before anyone else can open the machine. MySQL is the intended database. Point `DB_CONNECTION` at sqlite only for a first look on a laptop.

## After sign-in

1. Read the public home so the week’s calendar is in view.
2. Sign in. The dashboard counts shiurim rows and households.
3. Open **Shiurim**. Edit a seeded row or create one.
4. Fill Shiur, Teacher, Text, Heard, Minute, Finished, Takeaway.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Households** and check that the people on the rota are still marked active.

## What it will not decide

Candle lighting and Shabbat end times depend on the city. This desk stores the plan you made. It does not replace a local calendar or a rabbi.

Kehillacast does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## Later

- Export `shiur_episodes` when a household asks for its own copy.
- Remind stewards the day before a dated **Teacher** falls due.
- Let two people edit the same Kehillacast row without overwriting each other’s last note.
- Keep a weekly digest that lists open shiurim rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

