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

<p align="center"><img src="../docs/previa/hero.png" alt="FocusStudy dashboard with total hours, subjects studied, goal and progress bar"></p>

> [!NOTE]
> This is an academic project. The app's interface is available in Portuguese only.

## Features

<table>
  <tr>
    <td width="50%" valign="top"><img src="../docs/previa/painel.png" alt="Dashboard showing 17h 35min studied and 73% of the goal"><br><b>Dashboard and goal</b><br>Total hours, subjects studied and progress towards your goal on one screen.</td>
    <td width="50%" valign="top"><img src="../docs/previa/cronometro.png" alt="Study timer running at 24:37"><br><b>Study timer</b><br>Start, pause and finish a session, then add an optional note about what you studied.</td>
  </tr>
  <tr>
    <td width="50%" valign="top"><img src="../docs/previa/tarefas.png" alt="Task list with high, medium and low priorities"><br><b>Tasks</b><br>Priority and optional due date for each subject, completed in one click.</td>
    <td width="50%" valign="top"><img src="../docs/previa/materias.png" alt="Subject list with session notes expanded"><br><b>Subjects and notes</b><br>Hours, one optional file (JPEG, PNG or PDF) and the note history of each subject.</td>
  </tr>
  <tr>
    <td width="50%" valign="top"><img src="../docs/previa/conquistas.png" alt="Achievements, 3 of 6 unlocked"><br><b>Achievements</b><br>Six achievements unlocked automatically as you study.</td>
    <td width="50%" valign="top"><img src="../docs/previa/celular.png" alt="Dashboard, timer and tasks on phone screens"><br><b>On your phone too</b><br>The dashboard adapts to small screens.</td>
  </tr>
</table>

User accounts include sign-up, session-based login, hashed passwords, and editing of name, email and password.

| Achievement | How to unlock it |
| --- | --- |
| Primeira Sessão (First Session) | Record your first study session |
| 5 Horas Estudadas (5 Hours Studied) | Reach 5 hours in total |
| 20 Horas Estudadas (20 Hours Studied) | Reach 20 hours in total |
| Tarefa Concluída (Task Completed) | Complete your first task |
| Anotador (Note Taker) | Save 5 sessions with a note |
| Meta Atingida (Goal Reached) | Reach your hours goal |

## See it in action

A study session from start to finish, with time sped up:

<p align="center"><img src="../docs/previa/demo.gif" alt="Animation: starting the timer, finishing the session, writing a note, saving it and opening the subject list"></p>

## Tech stack

- PHP 7.4 or later, with the `mysqli` and `fileinfo` extensions
- MySQL or MariaDB
- Bootstrap 5.3 (loaded from a CDN, requires internet access)
- Vanilla JavaScript

## Getting started

These steps use [XAMPP](https://www.apachefriends.org/); any server with PHP and MySQL works.

1. Clone the repository into XAMPP's `htdocs` folder:

   ```bash
   git clone https://github.com/FilipeQueroz/FocusStudy.git
   ```

2. Start **Apache** and **MySQL** in the XAMPP control panel.
3. In phpMyAdmin (<http://localhost/phpmyadmin>), open **Import** and select `modelos/bd.sql`. The script creates the `focusstudy` database, its tables and the achievements.
4. If your MySQL does not use `root` with an empty password, update the credentials in `FocusStudy/config/conexao.php`.
5. Open <http://localhost/FocusStudy/FocusStudy/> and create an account.

The server needs write permission on `FocusStudy/uploads/` to store subject files.

## Project structure

```text
.
├── FocusStudy/          # PHP application
│   ├── config/          # Database connection and achievement rules
│   ├── dashboard/       # Dashboard, goal and study sessions
│   ├── js/              # JavaScript for the timer and notes
│   ├── login/           # Login, authentication and logout
│   ├── materias/        # Add, list and delete subjects
│   ├── tarefas/         # Create and complete tasks
│   ├── uploads/         # Files uploaded by users
│   ├── usuarios/        # Sign-up, settings and achievements
│   └── index.php        # Entry point (redirects to login)
├── docs/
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

| Table | Contents |
| --- | --- |
| `usuarios` | Accounts and hours goal |
| `materias` | Each user's subjects |
| `sessoes_estudo` | Duration, date and note of each session |
| `tarefas` | Tasks for each subject |
| `anotacoes` | Part of the data model, not used by the app yet |
| `conquistas` | Available achievements |
| `usuario_conquistas` | Achievements earned by each user (many-to-many) |

## Authors

- Filipe Mandelli Queroz
- Heitor Francisco Silva Vieira
