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

Make sure that the old database is deleted.<br>
Then create a new database with `localhost:<your port>/app/view/database.php`
