# Simple Practice Portfolio

This is a small practice portfolio site built with HTML/CSS/JS and PHP (SQLite backend for contact messages).

## Run locally
1. Initialize the database (creates `data/messages.sqlite`):

```bash
cd "c:\Users\user\Desktop\my portfolio\portfolio-site"
php init_db.php
```

2. Start the PHP built-in server (serve `public/`):

```bash
cd public
php -S localhost:8000
```

3. Open http://localhost:8000 in your browser, go to Contact to send a test message.

## Where data is stored
- Messages are stored in `data/messages.sqlite` (SQLite). You can inspect it with `sqlite3` or a GUI DB browser.

## Customize
- Edit `public/index.php` content and project cards.
- Add real images into `public/assets/images/` and update links.
- Extend the backend (`save_message.php`) or add an admin page to view messages.

Happy practicing!