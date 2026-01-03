FROM php:8.2-apache

# نسخ ملفات المشروع
COPY src/ /var/www/html/

EXPOSE 80
git init
git add .
git commit -m "Dockerize project and add README"
