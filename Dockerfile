FROM php:8.3-apache

# cURL is compiled into the official PHP image; fail the build if it is missing.
RUN php -m | grep -qi '^curl$' && echo "cURL extension OK"

# Production PHP settings: hide errors and paths from visitors.
RUN { \
      echo 'display_errors=Off'; \
      echo 'display_startup_errors=Off'; \
      echo 'log_errors=On'; \
      echo 'expose_php=Off'; \
    } > /usr/local/etc/php/conf.d/production.ini

# Drop default Apache content and copy the app into the document root.
RUN rm -f /var/www/html/index.html
COPY index.php download.php /var/www/html/
RUN chown -R www-data:www-data /var/www/html

# Keep Apache from advertising its version.
RUN a2disconf security >/dev/null 2>&1 || true \
 && printf 'ServerTokens Prod\nServerSignature Off\n' > /etc/apache2/conf-available/hardening.conf \
 && a2enconf hardening

COPY docker-entrypoint.sh /usr/local/bin/docker-entrypoint.sh
RUN chmod +x /usr/local/bin/docker-entrypoint.sh

ENV PORT=10000
EXPOSE 10000

ENTRYPOINT ["docker-entrypoint.sh"]
