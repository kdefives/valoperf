# valoperf

## How to setup your dev environment

### Prerequisites
- On Windows 10, install WSL2 (ubuntu shoud be good)
- Install Docker-Desktop
- Launch docker-desktop. Normally, docker-desktop will automatically
start your WSL2 Ubuntu
- Add this line in your Windows hosts file C:/Windows/System32/drivers/etc/hosts :
```txt
127.0.0.1 local.valoperf.com
```

### Step to be executed on the WSL ubuntu
```cli
git clone ... 
cd valoperf
docker-compose build   (To build the docker images)
docker-compose up -d database-valoperf adminer php-fpm-valoperf nginx-valoperf    (To start the application)
docker-compose exec php-fpm-valoperf bash   (If you want to enter in the container, for instance to execute Symfony command for clean the cache, etc...http://local.valoperf.com)
```