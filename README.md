# Ça Roule

The website is available under this address : [ca-roule.rf.gd](https://ca-roule.rf.gd/index.html)

## Local Deployement

A web server is needed for 3D support.
If you want to use Nginx, download it there : [nginx.org/en/download.html](https://nginx.org/en/download.html)

Then modify `conf/nginx.conf`. You could use this server configuration (please modify `[your path]`):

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
