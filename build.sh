#!/bin/sh
composer install
find . -name "*.php" -print0 | xargs -0 -n1 php -l
zip -r build/sr-content-hub.zip . -x "*.git*" "tests/*" "build/*"
