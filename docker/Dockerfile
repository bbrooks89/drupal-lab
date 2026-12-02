# Drupal 11 on Apache + PHP (official image), plus Drush and a MySQL client.
FROM drupal:11.4-apache

# Match the container's www-data user to your Linux user (usually 1000:1000)
# so files written into the bind-mounted folders stay owned by you.
ARG HOST_UID=1000
ARG HOST_GID=1000
RUN groupmod -o -g ${HOST_GID} www-data \
 && usermod -o -u ${HOST_UID} -g ${HOST_GID} www-data

RUN apt-get update \
 && apt-get install -y --no-install-recommends git unzip default-mysql-client \
 && rm -rf /var/lib/apt/lists/*

# Drupal lives in /opt/drupal (a Composer project); /var/www/html -> /opt/drupal/web
WORKDIR /opt/drupal
ENV COMPOSER_ALLOW_SUPERUSER=1
RUN composer require drush/drush --no-interaction --no-progress
ENV PATH="/opt/drupal/vendor/bin:${PATH}"

# Folders Drupal writes to must belong to www-data
RUN mkdir -p web/sites/default/files config/sync \
 && chown -R www-data:www-data web/sites web/modules web/themes config /var/www
