FROM php:8.2-apache
RUN apt-get update && apt-get install -y cron iputils-ping net-tools openssh-client && rm -rf /var/lib/apt/lists/*
RUN docker-php-ext-install mysqli
RUN echo "allow_url_include=On" >> /usr/local/etc/php/conf.d/labs.ini && echo "display_errors=On" >> /usr/local/etc/php/conf.d/labs.ini
COPY . /var/www/html
RUN chmod +x /var/www/html/rotina.sh && chown www-data:www-data /var/www/html -R && chmod 766 /var/www/html/rotina.sh && chmod 600 /var/www/html/backup/id_rsa
RUN echo "* * * * * root /var/www/html/rotina.sh" > /etc/cron.d/rotina && chmod 644 /etc/cron.d/rotina && crontab /etc/cron.d/rotina
RUN echo "ssh visitante@movimento -p 2222" >> /root/.bash_history
CMD bash -c "cron && apache2-foreground"
