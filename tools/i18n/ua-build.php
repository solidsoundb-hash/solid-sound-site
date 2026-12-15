<?php
/* Build plugin/solid-sound-custom/src/modules/i18n-dict-ua.php from docs/i18n/ua-todo.json (15.12, for the Copywriter).
   Fill the values in the JSON (keys = exact visible English text, same as the German dictionary), then run:  php tools/i18n/ua-build.php
   Empty values are skipped, so a partial dictionary works: those texts simply stay English. Then node tools/build.mjs. */
$root = dirname( __DIR__, 2 );
$src = json_decode( file_get_contents( $root . '/docs/i18n/ua-todo.json' ), true );
if ( ! is_array( $src ) ) { fwrite( STDERR, "ua-todo.json is not valid JSON\n" ); exit( 1 ); }
$d = array_filter( $src, function ( $v ) { return is_string( $v ) && '' !== trim( $v ); } );
$json = json_encode( $d, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES );
$php = "<?php\n/* Ukrainian texts for modules/i18n-pages.php: \"English (exact visible text)\": \"Українська\". Built by tools/i18n/ua-build.php from\n   docs/i18n/ua-todo.json (Copywriter). Prices, product names, brands, plugin names stay as they are. */\nif ( ! defined( 'ABSPATH' ) ) exit;\nreturn json_decode( <<<'SSUA'\n" . $json . "\nSSUA\n, true );\n";
file_put_contents( $root . '/plugin/solid-sound-custom/src/modules/i18n-dict-ua.php', $php );
echo count( $d ) . ' of ' . count( $src ) . " texts translated → modules/i18n-dict-ua.php\n";
