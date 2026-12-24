## Quick start

1. Clone this repo.
2. Copy `.env.example` to `.env` and modify it.
3. Run `docker compose up -d --build`
4. Enter php container: `docker exec -it <PROJECT_NAME>-php /bin/bash`
5. Run `composer install`

Now you can see running app at `http://localhost:<EXTERNAL_PORT>`