<p align="center"><img src="../docs/logo.svg" width="88" alt="FocusStudy logo"></p>

<h1 align="center">FocusStudy</h1>

<p align="center"><b>Organize your studies, time every session and track your goal.</b><br>
A PHP and MySQL web app with tasks, notes and achievements.</p>

<p align="center">
  <img src="https://img.shields.io/badge/PHP-7.4%2B-777BB4?logo=php&logoColor=white" alt="PHP 7.4 or later">
  <img src="https://img.shields.io/badge/MySQL-MariaDB-4479A1?logo=mysql&logoColor=white" alt="MySQL or MariaDB">
  <img src="https://img.shields.io/badge/Bootstrap-5.3-7952B3?logo=bootstrap&logoColor=white" alt="Bootstrap 5.3">
  <img src="https://img.shields.io/badge/JavaScript-vanilla-F7DF1E?logo=javascript&logoColor=black" alt="Vanilla JavaScript">
</p>

<p align="center"><a href="../README.md">Português</a> · <b>English</b></p>

<p align="center"><a href="#features">Features</a> · <a href="#see-it-in-action">See it in action</a> · <a href="#achievements">Achievements</a> · <a href="#getting-started">Getting started</a> · <a href="#troubleshooting">Troubleshooting</a></p>

<p align="center"><img src="../docs/previa/hero.png" alt="FocusStudy dashboard with total hours, subjects studied, goal and progress bar"></p>

> [!NOTE]
> The app's interface is available in Portuguese only.

## About

FocusStudy brings together what usually ends up scattered across notebooks, spreadsheets and apps: your subjects, the time spent on each one, your tasks and what you covered in every session. Each person has their own account and sees only their own data.

It was built as an academic project with PHP and MySQL, without a back-end framework, to practice creating, reading, updating and deleting data, user sessions and database modeling.

## Features

<table>
  <tr>
    <td width="50%" valign="top"><img src="../docs/previa/painel.png" alt="Dashboard with total hours, hours this week and weekly goal progress"><br><b>Dashboard and weekly goal</b><br>Total hours, subjects studied and how far you are from this week's goal.</td>
    <td width="50%" valign="top"><img src="../docs/previa/cronometro.png" alt="Study timer running at 24:37"><br><b>Study timer</b><br>Start, pause and finish a session, then add an optional note about what you studied.</td>
  </tr>
  <tr>
    <td width="50%" valign="top"><img src="../docs/previa/tarefas.png" alt="Task list with high, medium and low priorities"><br><b>Tasks</b><br>Priority and optional due date for each subject. Complete in one click, edit or reopen when needed.</td>
    <td width="50%" valign="top"><img src="../docs/previa/materias.png" alt="Subject list with session notes expanded"><br><b>Subjects and notes</b><br>Hours, one optional file (PDF, JPG or PNG, up to 10 MB) and the session history, with notes, of each subject.</td>
  </tr>
  <tr>
    <td width="50%" valign="top"><img src="../docs/previa/conquistas.png" alt="Achievements, 3 of 6 unlocked"><br><b>Achievements</b><br>Six achievements unlocked automatically as you study.</td>
    <td width="50%" valign="top"><img src="../docs/previa/celular.png" alt="Dashboard and subject list on phone screens"><br><b>On your phone too</b><br>Every screen adapts, and the subject table becomes a list of cards.</td>
  </tr>
  <tr>
    <td width="50%" valign="top"><img src="../docs/previa/graficos.png" alt="Charts of hours by week and by subject"><br><b>Hours charts</b><br>The last 8 weeks compared with your goal, and the total for each subject.</td>
    <td width="50%" valign="top"><img src="../docs/previa/editar.png" alt="Form for editing a subject"><br><b>Editing</b><br>Fix a subject's name, hours and file, or any detail of a task or session.</td>
  </tr>
</table>

- **Account:** sign-up, session-based login, and editing of name, email and password.
- **Subjects:** can start with the hours you have already studied. They can be edited, and deleting one asks for confirmation.
- **Hours:** the total adds the hours entered when creating subjects to the timed sessions.
- **Weekly goal:** counts timed sessions from Monday to Sunday and starts over every week.
- **Tasks:** sorted by due date. Completed tasks move to a separate list, where they can be reopened or deleted.
- **Sessions:** each one can be corrected or deleted later, and the hours are recalculated.

## How it works

1. **Create an account** and log in.
2. **Add your subjects**, with the hours already studied and a supporting file if you like.
3. **Set your weekly hours goal** on the dashboard.
4. **Start the timer** after choosing a subject. When you finish, write down what you studied.
5. **Follow your progress** towards the goal, your pending tasks and your achievements.

## See it in action

A study session from start to finish, with time sped up:

<p align="center"><img src="../docs/previa/demo.gif" alt="Animation: starting the timer, finishing the session, writing a note, saving it and opening the subject list"></p>

## Achievements

| Achievement | How to unlock it |
| --- | --- |
| 🏆 Primeira Sessão (First Session) | Record your first study session |
| 🏆 5 Horas Estudadas (5 Hours Studied) | Reach 5 hours in total |
| 🏆 20 Horas Estudadas (20 Hours Studied) | Reach 20 hours in total |
| 🏆 Tarefa Concluída (Task Completed) | Complete your first task |
| 🏆 Anotador (Note Taker) | Save 5 sessions with a note |
| 🏆 Meta Atingida (Goal Reached) | Reach your weekly hours goal |

Unlocked achievements appear under **Configurações** (Settings), with the date you earned them.

## Tech stack

| Layer | Technology | Used for |
| --- | --- | --- |
| Back end | PHP 7.4 or later | Pages, sessions and achievement rules |
| Database | MySQL or MariaDB | Users, subjects, sessions, tasks and achievements |
| Interface | Bootstrap 5.3 | Responsive layout and components |
| Interaction | Vanilla JavaScript | Timer and showing notes |

## Getting started

**You need:** [Git](https://git-scm.com/), internet access to load Bootstrap, and [XAMPP](https://www.apachefriends.org/), which already includes PHP and a database. Any other server with PHP (`mysqli` and `fileinfo` extensions) and MySQL also works.

1. Clone the repository into XAMPP's `htdocs` folder:

   ```bash
   git clone https://github.com/FilipeQueroz/FocusStudy.git
   ```

2. Start **Apache** and **MySQL** in the XAMPP control panel.
3. In phpMyAdmin (<http://localhost/phpmyadmin>), open **Import** and select `modelos/bd.sql`. The script creates the `focusstudy` database, its tables and the achievements.
4. If your MySQL does not use `root` with an empty password, update the credentials in `FocusStudy/config/conexao.php`.
5. Open <http://localhost/FocusStudy/FocusStudy/> and create an account.

To put the app online, follow the [hosting guide](../docs/hospedagem.md) (in Portuguese).

## Project structure

```text
.
├── FocusStudy/          # PHP application
│   ├── config/          # Database, session, security and achievement rules
│   ├── css/             # Style adjustments, mainly for phones
│   ├── dashboard/       # Dashboard, goal and study sessions
│   ├── js/              # JavaScript for the timer, notes and HTTPS
│   ├── login/           # Login, authentication and logout
│   ├── materias/        # Add, list, edit and delete subjects
│   ├── sessoes/         # Edit and delete study sessions
│   ├── tarefas/         # Create, edit, complete and delete tasks
│   ├── uploads/         # Files uploaded by users
│   ├── usuarios/        # Sign-up, settings and achievements
│   └── index.php        # Entry point (redirects to login)
├── docs/
│   ├── hospedagem.md    # Hosting guide (in Portuguese)
│   ├── logo.svg         # Project logo
│   ├── previa/          # Preview images and animation
│   └── telas/           # Images for the Portuguese documentation
├── modelos/
│   ├── bd.sql           # Database script
│   ├── Conceitual_1.brM3  # Conceptual model (brModelo)
│   ├── Lógico_1.brM3    # Logical model (brModelo)
│   └── Descrição.docx   # Project description
├── readme/              # Documentation in Portuguese and English
├── README.md            # Repository home page
└── Nomes.txt            # Authors
```

## Database

```mermaid
erDiagram
    usuarios ||--o{ materias : "adds"
    usuarios ||--o{ sessoes_estudo : "records"
    materias ||--o{ sessoes_estudo : "has"
    materias ||--o{ tarefas : "has"
    materias ||--o{ anotacoes : "has"
    usuarios ||--o{ usuario_conquistas : "earns"
    conquistas ||--o{ usuario_conquistas : "earned in"
```

| Table | Contents |
| --- | --- |
| `usuarios` | Accounts and weekly hours goal |
| `materias` | Each user's subjects |
| `sessoes_estudo` | Duration, date and note of each session |
| `tarefas` | Tasks for each subject |
| `anotacoes` | Part of the data model, not used by the app yet (notes are stored in `sessoes_estudo`) |
| `conquistas` | Available achievements |
| `usuario_conquistas` | Achievements earned by each user (many-to-many) |
| `tentativas_login` | Recent failed logins, used to limit attempts |

## Security

- Passwords are stored as hashes (`password_hash`), never as plain text.
- Queries with user data use prepared statements, against SQL injection.
- Text typed by users is escaped before being displayed, against HTML code execution.
- Uploaded files are checked by content and saved under random names. Only the subject's owner can open them, after logging in.
- Actions that change account data require a secret session token, against CSRF (actions triggered by another site).
- Login is blocked for 15 minutes after 5 wrong passwords, and the error message does not reveal which emails have an account.
- Outside `localhost`, the site directs visitors to HTTPS.

> [!WARNING]
> The default configuration is for local use. Before publishing online, use a MySQL user with a password, a server that supports `.htaccess`, and HTTPS.

## Troubleshooting

<details>
<summary><b>I get a database connection error</b></summary>

Check that MySQL is running in XAMPP, that `modelos/bd.sql` was imported, and that the user and password in `FocusStudy/config/conexao.php` are correct.
</details>

<details>
<summary><b>The page is not found (404 error)</b></summary>

The address follows the folder name in `htdocs`. If it is called `FocusStudy`, use `http://localhost/FocusStudy/FocusStudy/`: the first part is the repository and the second is the app.
</details>

<details>
<summary><b>The page opens without colors or formatting</b></summary>

Bootstrap is loaded from the internet. Check your connection and reload the page.
</details>

<details>
<summary><b>The subject's file was not saved</b></summary>

Only PDF, JPG, JPEG and PNG files up to 10 MB are accepted. If the page shows a lower limit, it comes from PHP: increase `upload_max_filesize` and `post_max_size` in `php.ini` and restart Apache. The server also needs write permission on `FocusStudy/uploads/`.
</details>

## Authors

- Filipe Mandelli Queroz
- Heitor Francisco Silva Vieira
