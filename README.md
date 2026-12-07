# AI Home Tutor

A learning platform for students in Classes 6 to 12. It combines AI doubt-solving, MCQ tests and progress tracking in one place.

**Live site:** https://ai-home-tutor.infinityfree.me/dashboard.php

## Features

- **AI tutor:** type a topic and get a detailed explanation from the Gemini API, with follow-up questions.
- **MCQ tests:** AI-generated multiple-choice tests by class, subject and chapter. Every attempt is saved.
- **Progress page:** a navigable month-view calendar of exam attempts, with per-exam popovers and score colour-coding.
- **Video resources:** YouTube search for lessons by topic.
- **PDF export:** reports generated with FPDF.
- **Accounts:** registration, login and a profile page.

## Tech stack

PHP, MySQL, JavaScript (Fetch API), Gemini API, YouTube Data API

## How it works

- `exam_attempts_table.sql` defines the table behind the progress calendar.
- `mcq_test.php` posts each finished attempt to `php_action/save_exam.php` with the Fetch API, and `progress.php` renders the saved attempts as a calendar.
- `learn.php` and `mcq_test.php` call `php_action/gemini_proxy.php`. The proxy checks that the user is logged in, rate-limits requests, and adds the API key on the server, so the key never reaches the browser.

## Security notes

- Output is escaped before rendering, and JSON passed into pages is encoded with `JSON_HEX_TAG`, to guard against injection.
- Passwords are hashed with `password_hash`.
- Database credentials and API keys live in `config.php`, which is not committed.

## Run locally

1. Install XAMPP (or any PHP 8 and MySQL stack) and clone this repo into the web root.
2. Create a MySQL database and import `exam_attempts_table.sql`. The full schema export for the other tables is not in this repo yet.
3. Copy `config.example.php` to `config.php` and fill in your database details and API keys.
4. Open `http://localhost/AI_HOME_TUTOR/`.

## Author

Soumyadeep Purkayastha. [Portfolio](https://psoumyadeep.github.io/PORTFOLIO/) | [LinkedIn](https://www.linkedin.com/in/soumyadeep-purkayastha/)
