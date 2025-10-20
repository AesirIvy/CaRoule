# Ça Roule

A web server is needed for 3D support.

A Nginx server configuration, please modify `[your path]`:

```nginx
server {
	listen       80;
	server_name  localhost;

	root [your path]/CaRoule/model;

	location / {
		index index.html;
	}

	location = /favicon.ico {
		access_log off;
		log_not_found off;
	}

	error_page 404 /error/404.html;
	location = /error/404.html {
		internal;
	}
}
```

Then paste and go to this URL: `http://localhost/`
