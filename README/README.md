# アプリケーション名
contact-form-test
## 環境構築
docker-compose build
docker-compose up -d
docker-compose exec app php artisan migrate --seed
## 使用技術(実行環境)
Laravel 8.x(言語やフレームワーク、バージョンなどが記載されていると良い)
PHP 8.1.33
Laravel 8.83.29
MariaDB 11.8.3 (MySQL互換)
Composer 2.x
Docker / docker-compose
Nginx
## ER図
README/images/ER図.png
## URL
開発環境：http://localhost/