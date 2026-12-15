FROM dunglas/frankenphp:1-php8.4

WORKDIR /app

COPY Caddyfile /etc/frankenphp/Caddyfile
COPY . /app

CMD ["frankenphp", "run", "--config", "/etc/frankenphp/Caddyfile"]
