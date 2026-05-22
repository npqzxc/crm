FROM php:8.2-apache

# 安装 PDO MySQL 扩展
RUN docker-php-ext-install pdo pdo_mysql

# 启用 Apache mod_rewrite
RUN a2enmod rewrite

# 配置 Apache
RUN echo '<Directory /var/www/html>\n\
    Options Indexes FollowSymLinks\n\
    AllowOverride All\n\
    Require all granted\n\
</Directory>' > /etc/apache2/conf-available/docker-php.conf \
    && a2enconf docker-php

# 设置工作目录
WORKDIR /var/www/html

# 复制应用代码
COPY . /var/www/html/

# 设置权限
RUN chown -R www-data:www-data /var/www/html \
    && chmod -R 755 /var/www/html

# 暴露端口
EXPOSE 80

CMD ["apache2-foreground"]
