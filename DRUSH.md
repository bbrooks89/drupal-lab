# Handy Drush commands

Run from the repo folder. `./drush` runs Drush inside the container as www-data.

| Command | What it does |
| --- | --- |
| `./drush cr` | Rebuild all caches (run after changing PHP, YAML or Twig) |
| `./drush en lab_portfolio -y` | Enable a module |
| `./drush theme:enable brad_lab` | Enable a theme |
| `./drush cex -y` | Export config from the database to YAML in `config/sync` |
| `./drush cim -y` | Import YAML from `config/sync` into the database |
| `./drush ws` | Show recent log messages (watchdog) |
| `./drush uli --uri=http://localhost:8080` | One-time login link if you lock yourself out |
| `./drush user:password admin 'NewPass'` | Reset the admin password |
| `./drush status` | Drupal version, DB host, PHP version, config sync dir |
