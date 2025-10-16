FROM php:8.2-apache
RUN apt-get update && apt-get install -y cron && docker-php-ext-install mysqli
COPY php.ini /usr/local/etc/php/conf.d/seguranca.ini
COPY *.php /var/www/html/
COPY estilo.css /var/www/html/
COPY rotina.sh /var/www/html/
RUN chown -R www-data:www-data /var/www/html && chmod +x /var/www/html/rotina.sh
RUN echo "* * * * * root /var/www/html/rotina.sh" > /etc/cron.d/rotina && chmod 0644 /etc/cron.d/rotina
RUN echo "ssh lateral@lateral" >> /root/.bash_history
CMD ["bash","-c","cron && apache2-foreground"]
