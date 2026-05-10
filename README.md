## Tech Stack

- PHP
- MySQL
- Nginx
- Linux
- Plain HTML and CSS

## Project Structure

```text
db.sql
README.md

admin/
    newuser.php

socialnet/
    config.php
    auth.php
    menubar.php
    style.css
    signin.php
    index.php
    setting.php
    profile.php
    about.php
    signout.php

    createpost.php
    like.php
    comment.php
    addfriend.php
    acceptfriend.php
    friends.php
    search.php
```

## Database Setup

Import the database file:

```bash
mysql -u root -p < db.sql
```

The script creates the database named `socialnet` and all required tables.

## Database Connection Setup

The database connection is in `socialnet/config.php`.

Default values:

```php
$host = "localhost";
$dbname = "socialnet";
$dbuser = "root";
$dbpass = "";
```

Change these values if your MySQL username or password is different.

## Application URLs

- `/admin/newuser.php`
- `/socialnet/signin.php`
- `/socialnet/index.php`
- `/socialnet/setting.php`
- `/socialnet/profile.php`
- `/socialnet/about.php`
- `/socialnet/signout.php`
- `/socialnet/friends.php`
- `/socialnet/search.php`

## How To Test

1. Import `db.sql`.
2. Open `/admin/newuser.php`.
3. Create at least two users.
4. Sign in at `/socialnet/signin.php`.
5. Create posts.
6. Like and comment.
7. Search another user.
8. Send friend request.
9. Accept friend request.
10. Sign out.

## Student Information

Student Name: YOUR NAME

Student Number: YOUR STUDENT NUMBER
