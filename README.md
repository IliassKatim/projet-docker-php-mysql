# Application Web PHP + MySQL avec Docker Compose

## Description

Application PHP permettant d'enregistrer des utilisateurs dans une base de données MySQL.

## Services

| Service | URL |
|-------|------|
| Web | http://localhost:8080 |
| phpMyAdmin | http://localhost:8081 |
| MySQL | localhost:3307 |

## Lancer le projet

git clone https://github.com/USERNAME/projet-docker-php-mysql.git

cd projet-docker-php-mysql

mkdir -p MySQL/data

docker-compose up -d

## Technologies

- PHP 7.4
- MySQL 5.7
- Docker
- Docker Compose