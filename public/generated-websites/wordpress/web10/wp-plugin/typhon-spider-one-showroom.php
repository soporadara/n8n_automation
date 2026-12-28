<?php
/**
 * Plugin Name: TYPHON SPIDER ONE Showroom Companion
 * Plugin URI: https://web10.local/
 * Description: Provides [typhon_ecwid_store] and [typhon_freight_quote] shortcodes for Ecwid Store #80100025 with clean URL configuration.
 * Version: 1.0.0
 * Author: TYPHON Machinery USA
 * Text Domain: typhon-spider-companion
 * Auto Activate: false
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'TYPHON_PLUGIN_AUTO_ACTIVATE', false );

function typhon_companion_ecwid_shortcode() {
	ob_start();
	?>
	<div class="ecwid-embed-wrap">
		<div id="my-store-80100025"></div>
		<script>
			window.ec = window.ec || {};
			window.ec.config = window.ec.config || {};
			window.ec.config.storefrontUrls = { cleanUrls: true };
		</script>
		<script data-cfasync="false" type="text/javascript" src="https://app.ecwid.com/script.js?80100025&data_platform=code" charset="utf-8" async></script>
		<script type="text/javascript">
			window.addEventListener('load', function () {
				if (typeof xProductBrowser === 'function') {
					xProductBrowser("categoriesPerRow=3","views=grid(20,3) list(60) table(60)","categoryView=grid","searchView=list","id=my-store-80100025");
				}
			});
		</script>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'typhon_ecwid_store', 'typhon_companion_ecwid_shortcode' );
