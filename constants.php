<?php

    //Role
    define("TBL_ROLE", "Role");
    define("COL_ROLE_ID", "role_id");
    define("COL_ROLE_NAME", "name");

    //Users
    define("TBL_USERS", "Users");
    define("COL_USERS_ID", "user_id");
    define("COL_USERS_ROLE_ID", "role_id");
    define("COL_USERS_USERNAME", "username");
    define("COL_USERS_EMAIL", "email");
    define("COL_USERS_PASSWORD", "password");

    //Genre
    define("TBL_GENRE", "Genre");
    define("COL_GENRE_ID", "genre_id");
    define("COL_GENRE_NAME", "name");

    //Movie
    define("TBL_MOVIE", "Movie");
    define("COL_MOVIE_ID", "movie_id");
    define("COL_MOVIE_GENRE_ID", "genre_id");
    define("COL_MOVIE_NAME", "name");
    define("COL_MOVIE_DIRECTOR", "director");
    define("COL_MOVIE_YEAR", "year");
    define("COL_MOVIE_POSTER", "poster");
    define("COL_MOVIE_DESCRIPTION", "description");

    //Watchlist
    define("TBL_WATCHLIST", "Watchlist");
    define("COL_WATCHLIST_ID", "list_id");
    define("COL_WATCHLIST_USER_ID", "user_id");
    define("COL_WATCHLIST_MOVIE_ID", "movie_id");
