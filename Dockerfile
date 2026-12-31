FROM wordpress:php8.2-apache
COPY wp-content/mu-plugins/ /var/www/html/wp-content/mu-plugins/
COPY wp-content/themes/compastian-corporate/ /var/www/html/wp-content/themes/compastian-corporate/
EXPOSE 80
