# Cinevault

Cinevault is a PHP web application that allows users to browse movies, view movie details, and manage their personal watchlists.

The application also includes an admin page where administrators can add new movies to the database.

## Features

- **User Authentication**:  Users can register and log in to their accounts.
- **Movie Catalog**: Browse all available movies and search for movies by name.
- **Movie Details**: View information about each movie, including its director, release year, genre, poster, and description.
- **Personal Watchlist**: Add movies to or remove movies from your personal watchlist.
- **Admin Panel**: Administrators can add new movies, including uploading movie posters.
- **Session Management**: User sessions are used to manage authentication and access permissions.

## Technologies Used

- PHP
- MySQL
- HTML
- CSS
- JavaScript
- PDO (PHP Data Objects)

## Project Structure

```text
Cinevault/
│
├── css/                  # CSS stylesheets
├── images/               # Icons and image assets
├── js/                   # JavaScript files
├── uploads/              # Uploaded movie posters
│
├── admin.php             # Admin panel for adding movies
├── config.ini            # Database configuration
├── config.example.ini    # Example database configuration
├── constants.php         # Database table and column constants
├── db_utils.php          # Database operations
├── home.php              # Main movie catalog
├── index.php             # Login and registration page
├── moviepage.php         # Individual movie details
├── watchlist.php         # User's personal watchlist
│
├── cinevault.sql         # Database export
└── README.md
```

## Requirements

To run this project locally, you will need:

- WAMP Server (or another local PHP and MySQL environment).
- PHP with PDO MySQL extension enabled.
- MySQL.
- A web browser.

## Installation and Setup

### 1. Clone the repository

```bash
git clone git@github.com:Dixon3o/Cinevault.git
```

### 2. Move the project

Move the cloned `Cinevault` folder into your WAMP `www` directory.

### 3. Create the database

1. Start WAMP Server.
2. Open phpMyAdmin in your browser.
3. Create a database named `cinevault`.
4. Select the newly created database.
5. Open the Import tab.
6. Select the `cinevault.sql` file from the project.
7. Click Import or Go to import the database.

### 4. Configure the database connection

Open `config.example.ini` and use it as a template for your local `config.ini` file.

Update the database connection settings according to your local MySQL configuration:

```ini
host = localhost
database = cinevault
user = root
password =
```

Make sure the database name and credentials match your local setup.

### 5. Run the application

Open your browser and navigate to:

```text
http://localhost/Cinevault/
```

You should now be able to register an account and start using Cinevault.

## User Roles

Cinevault supports two user roles:

- **Regular User** – Can browse movies, search the catalog, view movie details, and manage a personal watchlist.
- **Administrator** – Has access to all regular user features, as well as the ability to add new movies through the admin panel.

## Movie Poster Uploads

Administrators can upload movie posters when adding new movies.

Supported image formats:

- JPEG
- PNG
- WEBP

Uploaded posters are stored in the `uploads/` directory.