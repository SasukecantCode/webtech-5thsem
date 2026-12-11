# newsapp/       plain PHP news site
# final-project/ CodeIgniter 4 version of the same site (same chanaya_times database)
.PHONY: setup install check ci-install ci-serve ci-check

# Apache serves /srv/http, not this repo. Override with: make install DEST=/srv/http/...
DEST ?= /srv/http/webtech_bs/News_project

# Interactive terminal prompts for MariaDB setup credentials; writes newsapp/server/config.local.php.
setup:
	php newsapp/setup.php

# Copy the plain PHP site to Apache's docroot. Rerun after editing local files.
install:
	test -f newsapp/server/config.local.php || { echo "Run 'make setup' first."; exit 1; }
	mkdir -p $(DEST)
	cp -R newsapp/. $(DEST)/
	rm -f $(DEST)/index.html
	@echo "Website: http://localhost/$(patsubst /srv/http/%,%,$(DEST))/"
	@echo "Records: http://localhost/phpmyadmin/ (database: chanaya_times)"

# Check PHP syntax only; this does not change or test real database records.
check:
	find newsapp -name '*.php' -print0 | xargs -0 -n1 php -l

# Install CodeIgniter dependencies and create .env from the template if missing.
ci-install:
	cd final-project && composer install
	test -f final-project/.env || cp final-project/env final-project/.env

# Needs PHP's intl extension enabled in /etc/php/php.ini (extension=intl).
ci-serve:
	cd final-project && php spark serve

ci-check:
	find final-project/app -name '*.php' -print0 | xargs -0 -n1 php -l
