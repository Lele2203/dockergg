FROM php:8.2-apache

# 1. Cài đặt thư viện cần thiết
RUN apt-get update && apt-get install -y \
    git \
    curl \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    unzip

# 2. Cài extension PHP cho Laravel
RUN docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd

# 3. Kích hoạt Mod Rewrite của Apache (Bắt buộc cho Laravel)
RUN a2enmod rewrite

# 4. CHỈNH SỬA CẤU HÌNH APACHE ĐỂ TRỎ VÀO THƯ MỤC /public
ENV APACHE_DOCUMENT_ROOT /var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf
RUN sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

# 5. Cài Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# 6. Thiết lập thư mục làm việc
WORKDIR /var/www/html

# 7. Chép code vào
COPY . .

# 8. Cấp quyền cho thư mục storage (để Laravel ghi log không bị lỗi)
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache /var/www/html/database