# Database setup for groupmates

This folder contains the two SQL files needed to create a fresh local database and add the shared sample data. Share this folder with the PHP project folder as well; these SQL files do not include the website code.

## Import steps

1. Install/start XAMPP and turn on Apache and MySQL.
2. Open `http://localhost/phpmyadmin/`.
3. Use **Import** to import `schema.sql`. It creates the `university_sports` database and its tables.
4. Click `university_sports` in the left panel, open **Import**, and import `populate_initial_data.sql`.
5. Copy the PHP project folder into XAMPP's `htdocs`, for example as `sports_app`.
6. Open `http://localhost/sports_app/setup_admin.php` and create a personal admin account.

Do not import `upgrade_features.sql` for a fresh setup. That file is for upgrading an older database. Do not import the separate `demo_data.sql` unless you also want its extra sample rows.

## Sample student accounts

- IDs: `00001` through `00300`
- Password for all: `12345678`
- Emails use the requested `name@g.bracu.ac.bd` style as sample addresses; they are not real inboxes.

The seed file adds the requested five sports, 300 students, 30 referees, and referee qualifications. It does not create an admin account, tournament, or team. The admin is created through the website; tournaments and teams can then be created in the app.
