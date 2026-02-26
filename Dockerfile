# Dockerfile — Instructions for building the PHP + Apache container image.
# Docker reads this file top to bottom, executing each instruction as a layer.
# The resulting image contains everything needed to run the application.

# FROM sets the base image — we start from the official PHP 8.3 image that includes Apache.
# 'php:8.3-apache' is pulled from Docker Hub (hub.docker.com).
# Apache is the web server that handles HTTP requests and serves PHP files.
FROM php:8.3-apache

# WORKDIR sets the default directory inside the container for all following instructions.
# /var/www/html is the standard Apache document root — files here are served over HTTP.
WORKDIR /var/www/html

# RUN executes a shell command during the image BUILD phase (not at runtime).
# docker-php-ext-install is a helper script included in the official PHP Docker images.
# It compiles and installs PHP extensions from source.
# 'pdo' installs the base PDO (PHP Data Objects) interface.
# 'pdo_mysql' installs the MySQL driver for PDO — allows connecting to MySQL databases.
# The old 'mysqli' extension and 'default-libmysqlclient-dev' package are NOT installed here —
# this is intentional: the project was refactored to use PDO only.
RUN docker-php-ext-install pdo pdo_mysql

# COPY copies files from the host machine (your computer) into the container image.
# '.' means "everything in the current directory on the host" (the project root).
# '/var/www/html/' is the destination inside the container.
# This makes all PHP files, views, etc. available to Apache inside the container.
COPY . /var/www/html/

# EXPOSE documents that this container listens on port 80 (standard HTTP port).
# This is documentation only — it doesn't actually open the port.
# The actual port mapping (8080:80) is defined in docker-compose.yml.
EXPOSE 80

# CMD defines the default command to run when the container starts.
# 'apache2-foreground' starts Apache in the foreground (not as a background daemon).
# Docker needs the process to stay in the foreground to know the container is alive.
# If Apache ran in the background, Docker would think the container exited and stop it.
CMD ["apache2-foreground"]
