# drupal-lab

A Drupal 11 home lab running in Docker (Apache + PHP + MySQL 8.4), with:

- **lab_portfolio** — a custom module: a `/portfolio/stats` page (route + controller + service + Twig), a *Latest projects* block plugin, a settings form backed by config, and OOP hooks.
- **brad_lab** — a custom theme on `stable9` with page and Project node templates, a preprocess file and a CSS library.
- **Content types** — Project and Experience, exported as YAML in `config/sync`.

## Run it

```bash
cp .env.example .env          # then edit the passwords and hash salt
docker compose up -d --build
./drush site:install standard --site-name="Brad's Drupal Lab" --account-name=admin -y
# Already installed and pulling new config? Import it instead:
./drush config:import -y && ./drush cr
```

Open http://localhost:8080.

## Layout

| Path | What it is |
|---|---|
| `docker/Dockerfile` | `drupal:11.4-apache` + Drush + MySQL client |
| `docker-compose.yml` | `drupal` (Apache/PHP) and `db` (MySQL) services, volumes |
| `web/sites/default/settings.php` | DB settings read from `.env`; config sync dir |
| `web/modules/custom/lab_portfolio` | Custom module |
| `web/themes/custom/brad_lab` | Custom theme |
| `config/sync` | Exported site configuration (content types, fields, blocks) |
| `drush` | Runs Drush inside the container |

Drupal core and contrib code come from the Docker image, so the repo holds only custom code and config.
