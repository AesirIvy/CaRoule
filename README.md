# Ça Roule

To see the updated site, reload the page without the cache using `Control+Shift+R`.

📁 **[Documentation en français de l'organisation du projet](ORGANISATION.md)** / French documentation for project organization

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

Create a new database or reset the old one with `localhost:<your port>/app/model/init_database.php`

## Project Structure

The root of the website resites inside `htdocs`.

`index.php` manage how http requests are handled

The `app` follow the MVC pattern:
- the files in `model` define our database
- the files in `view` descript how a page should be rendered
- the files in `controller` populate the `view` according to what is found in `model`
- additionally the files in `util` are often used php codes that is intended to be imported to easy development

`asset` directory contains the ressources used in the website, such as image and font

`extern` directory contains scripts coming from elsewhere

`source` directory contains the HTML | CSS | JS codes that are included inside a view

`user` directory is for storing the files uploaded by the user

## Template for New Page

```php
<?php
require_once $_SERVER["DOCUMENT_ROOT"] . "/app/util/global.php";
// example of database for user
// require_once rpath("/app/model/database.php");
// $user_dbman = new DatabaseManager("User");
?>

<!-- if footer.html has been included -->
<link rel="stylesheet" href="/source/style/footer.css">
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
