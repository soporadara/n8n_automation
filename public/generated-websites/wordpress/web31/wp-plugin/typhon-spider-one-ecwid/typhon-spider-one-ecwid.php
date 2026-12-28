<?php
/**
 * Plugin Name: TYPHON SPIDER ONE Ecwid Storefront Helper
 * Plugin URI: https://web31.local/
 * Description: Provides the [typhon_ecwid_store] shortcode for Ecwid Store #80100025 with clean URL routing and quick SKU search controls. Auto-activate disabled (auto_activate: false).
 * Version: 1.0.0
 * Author: TYPHON Machinery USA
 * Text Domain: typhon-spider-one-ecwid
 *
 * auto_activate: false
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Render embedded Ecwid Store #80100025 shortcode.
 *
 * @return string
 */
function typhon_spider_one_ecwid_shortcode() {
	ob_start();
	?>
	<div class="ecwid-shell">
		<div id="my-store-80100025"></div>
		<script>
			window.ec = window.ec || {};
			window.ec.config = window.ec.config || {};
			window.ec.config.storefrontUrls = { cleanUrls: true };
		</script>
		<script data-cfasync="false" type="text/javascript" src="https://app.ecwid.com/script.js?80100025&data_platform=code" charset="utf-8" async></script>
		<script type="text/javascript">
			(function mountStore() {
				if (typeof window.xProductBrowser === 'function') {
					window.xProductBrowser(
						"categoriesPerRow=3",
						"views=grid(20,3) list(60) table(60)",
						"categoryView=grid",
						"searchView=list",
						"id=my-store-80100025"
					);
				} else {
					setTimeout(mountStore, 150);
				}
			})();
		</script>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'typhon_ecwid_store', 'typhon_spider_one_ecwid_shortcode' );
