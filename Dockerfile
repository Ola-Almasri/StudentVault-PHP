FROM php:8.2-apache

# نسخ ملفات المشروع
COPY src/ /var/www/html/

EXPOSE 80
