# 公式のphp:8.3-apacheイメージをベースにする
FROM php:8.3-apache

# Apacheのrewriteモジュールを有効にするコマンドを実行
RUN a2enmod rewrite

# MySQL用のPHP拡張モジュール(PDO)をインストールする
RUN docker-php-ext-install pdo_mysql # <--- この行を追加