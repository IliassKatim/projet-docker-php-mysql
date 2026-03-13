FROM php:7.4-apache

# install mysqli extension
RUN docker-php-ext-install mysqli

# enable apache rewrite module
RUN a2enmod rewrite

EXPOSE 80

CMD ["apache2-foreground"]