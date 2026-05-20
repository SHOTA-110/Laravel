# 基礎から学ぶLaravelのまとめ
1から構築する方法は資料の中にLaravelについてまとめた資料がある  
もし完成品が見たいならgithubから以下の通りにクローンしてください  

[gitのURL](https://github.com/SHOTA-110/Laravel.git)

## githubからクローンするには？  
```
# 以下のコマンドはWSLで実行する
cd ~  
git clone https://github.com/SHOTA-110/Laravel.git #Sample-appは任意の名前にしてもいい  
cd Sample-app  #作ったフォルダに移動
composer install  #各種インストールする
bun install  

php artisan migrate --seed  #マイグレーション実行
#もしmigrateするときに何か聞かれたらyesを選択する  

```

また.envはセキュリティ上含まれていないのでコピーする必要がある  

.envの中身

```
APP_NAME=Laravel
APP_ENV=local
APP_KEY=base64:gg3JVNSoD1mHeVw+y/lGriBzdOhsYq2c37H/z9kUajo=
APP_DEBUG=true
APP_URL=http://localhost:8000

# APP_LOCALE=en
# APP_FALLBACK_LOCALE=en
# APP_FAKER_LOCALE=en_US

APP_LOCALE=ja   #ここをenからjaに変更
APP_FALLBACK_LOCALE=en
APP_FAKER_LOCALE=ja_JP

APP_MAINTENANCE_DRIVER=file
# APP_MAINTENANCE_STORE=database

# PHP_CLI_SERVER_WORKERS=4

BCRYPT_ROUNDS=12

LOG_CHANNEL=stack
LOG_STACK=single
LOG_DEPRECATIONS_CHANNEL=null
LOG_LEVEL=debug

DB_CONNECTION=sqlite
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=laravel
# DB_USERNAME=root
# DB_PASSWORD=

SESSION_DRIVER=database
SESSION_LIFETIME=120
SESSION_ENCRYPT=false
SESSION_PATH=/
SESSION_DOMAIN=null

BROADCAST_CONNECTION=log
FILESYSTEM_DISK=local
QUEUE_CONNECTION=database

CACHE_STORE=database
# CACHE_PREFIX=

MEMCACHED_HOST=127.0.0.1

REDIS_CLIENT=phpredis
REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379

MAIL_MAILER=smtp  #ここ
MAIL_SCHEME=null
MAIL_HOST=127.0.0.1
MAIL_PORT=1025  #ここ
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_FROM_ADDRESS="hello@example.com"
MAIL_FROM_NAME="${APP_NAME}"

AWS_ACCESS_KEY_ID=
AWS_SECRET_ACCESS_KEY=
AWS_DEFAULT_REGION=us-east-1
AWS_BUCKET=
AWS_USE_PATH_STYLE_ENDPOINT=false

VITE_APP_NAME="${APP_NAME}"
```