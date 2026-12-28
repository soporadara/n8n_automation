#!/usr/bin/env bash
# Staging WordPress Plugin Installer for ImpossibleMachinery WEB2 (web2)
# Downloads recommended plugins WITHOUT auto-activating on production.
set -euo pipefail
for PLUGIN in ecwid-shopping-cart wordpress-seo wpforms-lite litespeed-cache wordfence updraftplus; do
  echo "Installing $PLUGIN (inactive — activate manually after staging QA)..."
  wp plugin install "$PLUGIN" --force
done
echo "Done. Review wp-content/plugins/im-machinery-showcase and activate plugins manually in wp-admin."