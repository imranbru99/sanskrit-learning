# Devavani

Devavani plans one Sanskrit lesson, the sandhi or declension on the board, and the homework line.

![List in Devavani](docs/screenshots/list.svg)

![Form in Devavani](docs/screenshots/form.svg)

![Pocket view of Devavani](docs/screenshots/pocket.svg)

Devavani is a Hinduism desk for **Sanskrit Learning**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Sanskrit** and **Families**.

## The work this week

Diwali 2026 fell on 8 November. Early December is Margashirsha, after the lamps, with Pausha and Makar Sankranti still ahead in January 2027. A temple office still takes tithi and nakshatra from its local panchang, not from a single national clock.

In Devavani, that week is not a banner. You open **Sanskrit** and write **Lesson** while the date is still true. Devavani plans one Sanskrit lesson, the sandhi or declension on the board, and the homework line.

## Screens

The three pictures are this product. The list shows saved sanskrit rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## What the desk stores

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Lesson | `lesson_title` | string | written by the steward |
| Topic | `topic_name` | string | written by the steward |
| Taught | `taught_on` | date | written by the steward |
| Homework | `homework` | string | written by the steward |
| Level | `level` | select | varna, sandhi, shabda, sloka |
| Ready | `ready` | bool | written by the steward |
| Note | `note` | text | written by the steward |

**Lesson.** On the Sanskrit form this is the string a steward fills for Devavani. A saved example from the seeder looks like: Lesson 1.

**Topic.** On the Sanskrit form this is the string a steward fills for Devavani. A saved example from the seeder looks like: Topic 1.

**Taught.** On the Sanskrit form this is the date a steward fills for Devavani. A saved example from the seeder looks like: 2026-12-02.

**Homework.** On the Sanskrit form this is the string a steward fills for Devavani. A saved example from the seeder looks like: Homework 1.

**Level.** On the Sanskrit form this is the select a steward fills for Devavani. A saved example from the seeder looks like: varna.

**Ready.** On the Sanskrit form this is the bool a steward fills for Devavani. A saved example from the seeder looks like: yes.

**Note.** On the Sanskrit form this is the text a steward fills for Devavani. A saved example from the seeder looks like: Notes for note on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## Three saved rows

| Lesson | Topic | Taught | Homework | Level | Ready | Note |
| --- | --- | --- | --- | --- | --- | --- |
| Lesson 1 | Topic 1 | 2026-12-02 | Homework 1 | varna | yes | Notes for note on record 1. |
| Lesson 2 | Topic 2 | 2026-12-03 | Homework 2 | sandhi | no | Notes for note on record 2. |
| Lesson 3 | Topic 3 | 2026-12-04 | Homework 3 | shabda | yes | Notes for note on record 3. |

The seeder writes these three rows, plus three people on the families desk, so the admin is not an empty shell the first time you sign in.

## People beside the record

**Families** keeps the people around the practice: name, role, temple, a way to reach them, whether they are active, and a short note. Roles for this faith are family, priest, volunteer, student, guest. A record in Sanskrit can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Sign in at `/admin` with `admin@example.com` / `password`. Change that password before anyone else can open the machine. MySQL is the intended database. Point `DB_CONNECTION` at sqlite only for a first look on a laptop.

## A steward's hour

1. Read the public home so the week’s calendar is in view.
2. Sign in. The dashboard counts sanskrit rows and families.
3. Open **Sanskrit**. Edit a seeded row or create one.
4. Fill Lesson, Topic, Taught, Homework, Level, Ready, Note.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Families** and check that the people on the rota are still marked active.

## Honest limits

Tithi changes with the panchang used by the temple. This desk stores the observance you are keeping. It does not compute planetary positions.

Devavani does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## What can be added later

- Export `sandhi_lessons` when a household asks for its own copy.
- Remind stewards the day before a dated **Topic** falls due.
- Let two people edit the same Devavani row without overwriting each other’s last note.
- Keep a weekly digest that lists open sanskrit rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

