#### 1. Clone the project
```bash
git clone https://github.com/BOBKOVSERGEY/test-crm-api
```

#### 2. Ask the main developer  ` .env` files


#### 3. Run `composer install and docker images install`
Navigate into project folder using terminal and run

```bash
docker run --rm \
    -u "$(id -u):$(id -g)" \
    -v "$(pwd):/var/www/html" \
    -w /var/www/html \
    laravelsail/php84-composer:latest \
    composer install --ignore-platform-reqs
```

#### 4. Start the project in detached mode

```bash
./vendor/bin/sail up -d
```

or However, instead of repeatedly typing vendor/bin/sail to execute Sail commands, you may wish to configure a shell alias that allows you to execute Sail's commands more easily:

```bash
alias sail='[ -f sail ] && sh sail || sh vendor/bin/sail'
```

Once the shell alias has been configured, you may execute Sail commands by simply typing sail. The remainder of this documentation's examples will assume that you have configured this alias:

```bash
sail up -d
```

#### 5. Set encryption key

```bash
sail artisan key:generate --ansi
```

#### 6. Run commands for run migration

```bash
sail artisan migrate --seed
```
