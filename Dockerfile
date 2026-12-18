FROM php:8.3-cli
RUN apt-get update && apt-get install -y --no-install-recommends libpq-dev \
    && docker-php-ext-install pdo_pgsql \
    && apt-get clean && rm -rf /var/lib/apt/lists/*
WORKDIR /var/task
COPY . .
ENV PORT=80
EXPOSE 80
CMD ["sh","-c","php -S 0.0.0.0:${PORT:-80} -t /var/task"]
