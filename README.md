# Ça Roule

To see the updated site, reload the page without the cache using `Control+Shift+R`.

## Local Deployement

Install [XAMPP](https://www.apachefriends.org/index.html),
then add those lines in `.../xampp/apache/conf/extra/httpd-vhost.conf`
```
<VirtualHost *:80>
	DocumentRoot "<full path to the repo>/htdocs"
	ServerName ca-roule.fr

	<Directory "<full path to the repo>/htdocs">
		AllowOverride All
		Require all granted
		Options Indexes FollowSymLinks
		DirectoryIndex index.php
	</Directory>
</VirtualHost>
```
And also remember to modify `config.ini` depending on your setup.

Create a new database or reset the old one with `localhost:<your port>/app/models/database.php`

## Project Structure

The root of the website resites inside `htdocs`. All subdirectories (including static sources like `asset`, `source`, `error`, `extern`, `extra`, `user`, and configuration helpers such as `config.ini`, `debug.*`, `favicon.ico`) are versioned, so they appear intact in any pull request or clone.

`index.php` manage how http requests are handled

The `app` follow the MVC pattern:
- the files in `models` contain data access and persistence helpers
- the files in `views` describe how a page should be rendered
- the files in `controllers` populate the `view` according to what is found in `models`
- additionally the files in `helpers` are reusable PHP utilities that are intended to be imported to ease development

`asset` directory contains the ressources used in the website, such as image and font.

`extern` directory contains scripts coming from elsewhere.

`source` directory contains the HTML | CSS | JS codes that are included inside a view.

`user` directory is for storing the files uploaded by the user.

`database` directory stores the SQL dumps (structure, legal notices, demo data) that the database initializer imports. Keeping these files hors du répertoire `models` évite de mélanger données et logique tout en les conservant versionnées pour chaque pull request ou clone.

## Template for New Page

```php
<?php
require_once $_SERVER["DOCUMENT_ROOT"] . "/app/helpers/global.php";

// if this page need a controller:
require_once rpath(path_to_a_controller);

// if you will need a footer
include rpath("/source/style/footer.css");
?>

<link rel="stylesheet" href="/source/style/this_page.css">
<script async src="/source/script/this_page.js"></script>

<title>Ça Roule | This page title</title>

<!--if this page need a header-->
<?php include rpath("/source/hypertext/header.html") ?>

<main>
        <!--this page content-->
</main>

<!--if this page need a footer-->
<?php include rpath("/source/hypertext/footer.html") ?>
```

`master.css`, `main.js` and `helper.php` are already included inside `global.php`
