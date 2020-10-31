#!bin/bash

###
### Script to relead vendors
###

# Store logs in file
exec >> /home/pciehpko/logs/composer-update.log
exec 2>&1

# Clear cache
/usr/local/bin/php /home/pciehpko/public_html/bin/console cache:clear

# Install composer
mkdir /home/pciehpko/.composer/
mkdir /home/pciehpko/tools/
curl https://getcomposer.org/composer-stable.phar -o /home/pciehpko/tools/composer && chmod +x /home/pciehpko/tools/composer

# Remove vendors
rm -rf /home/pciehpko/public_html/vendor/*

# Install vendors
composer install --no-dev --optimize-autoloader

# Remove composer at the end
rm /home/pciehpko/tools/*

# Clear cache
/usr/local/bin/php /home/pciehpko/public_html/bin/console cache:clear

