ARG NGINX_VERSION=1.21-alpine

FROM nginx:${NGINX_VERSION}

WORKDIR /var/www

RUN chmod -R 766 /var/log/nginx

COPY app /var/www/
COPY docker/nginx/nginx.conf /etc/nginx/
COPY docker/nginx/sites/ /etc/nginx/sites-available
COPY docker/nginx/conf.d/ /etc/nginx/conf.d

EXPOSE 8081

CMD ["nginx"]
