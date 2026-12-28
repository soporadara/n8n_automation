#!/usr/bin/env bash
# Staging WordPress Plugin Installer for TYPHON TERROR XIX Heavy Compact Excavator (web55)
# Matches audited TYPHON production stack WITHOUT auto-activating on production.
set -euo pipefail
for PLUGIN in woocommerce elementor ecwid-shopping-cart seo-by-rank-math litespeed-cache woo-smart-compare woo-smart-wishlist woo-smart-quick-view wpforms-lite insert-headers-and-footers; do
  echo "Installing $PLUGIN (inactive — activate manually after staging QA)..."
  wp plugin install "$PLUGIN" --force
done
echo "Done. Review wp-content/plugins/im-machinery-showcase (includes clean-url.js) and activate plugins manually in wp-admin."