#!/bin/bash

###
### Script to relead vendors
###

# Store logs in file
exec >> /home/pciehpko/logs/symfony-clear-cache.log
exec 2>&1

# Clear cache
/usr/local/bin/php /home/pciehpko/public_html/bin/console cache:clear

