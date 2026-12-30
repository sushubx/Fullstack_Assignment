# Cit-E Cycling – Event Portal

A responsive web portal for a fictional national cycling competition. University coursework for **CET138 Full Stack Development** (BSc (Hons) Computer Systems Engineering, ISMT College Pokhara, University of Sunderland).

The module provided the page skeleton and the database. I built the functionality, validation and the interface.

## Features
**Public area**
- Landing page with hero section, event facts and prize categories
- Validated "Register interest" form, saved in the `interest` table

**Admin area (login required)**
- Login and logout with sessions
- Search participants by name and clubs by name (members, total and average distance and power)
- Edit a participant's power and distance, delete with a confirmation step
- Validation on all forms

## Provided vs. my work
| Provided by the module | My work |
|---|---|
| Basic HTML forms and menu pages | Visual design and responsive layout |
| PHP files with connection code and TODOs | Database logic (insert, select, update, delete) |
| `cycling.sql` | Login check, sessions and logout |
| Blank `dbconnect.php` | Search results, club totals and averages |
| | Validation and error handling |

## Tech
HTML5, CSS3, Bootstrap 5, PHP, MySQL. Custom dark "track and scoreboard" theme, responsive layout.

## Run locally
1. Start Apache and MySQL (XAMPP) and copy the folder into `htdocs`.
2. Create a database `cycling` and import `cycling.sql`.
3. Enter your database details in `dbconnect.php` (XAMPP: `localhost`, `root`, empty password).
4. Open `http://localhost/[folder-name]/`.

## Credits
Hero image: © Sportograf. Icons: Bootstrap Icons. Fonts: Google Fonts.
