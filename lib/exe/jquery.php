<?php

use dokuwiki\Cache\Cache;

if (!defined('DOKU_INC')) define('DOKU_INC', __DIR__ . '/../../');
if (!defined('NOSESSION')) define('NOSESSION', true); // we do not use a session or authentication here (better caching)
if (!defined('NL')) define('NL', "\n");
if (!defined('DOKU_DISABLE_GZIP_OUTPUT')) define('DOKU_DISABLE_GZIP_OUTPUT', 1); // we gzip ourself here
require_once(DOKU_INC . 'inc/init.php');

// MAIN
header('Content-Type: application/javascript; charset=utf-8');
jquery_out();

/**
 * Delivers the jQuery JavaScript
 *
 * We do absolutely nothing fancy here but concatenating the different files
 * and handling conditional and gzipped requests
 *
 * uses cache or fills it
 */
function jquery_out()
{
    global $INPUT;

    // the UI widget library is only needed for interaction-time features, so it is
    // requested separately after the page is ready instead of riding in the boot bundle
    if ($INPUT->bool('ui')) {
        $cache = new Cache('jqueryui', '.js');
        $files = [
            DOKU_INC . 'lib/scripts/jquery/jquery-ui.min.js'
        ];
    } else {
        $cache = new Cache('jquery', '.js');
        $files = [
            DOKU_INC . 'lib/scripts/jquery/jquery.min.js'
        ];
    }
    $cache_files = $files;
    $cache_files[] = __FILE__;

    // check cache age & handle conditional request
    // This may exit if a cache can be used
    $cache_ok = $cache->useCache(['files' => $cache_files]);
    http_cached($cache->cache, $cache_ok);

    $js = '';
    foreach ($files as $file) {
        $js .= file_get_contents($file) . "\n";
    }
    stripsourcemaps($js);

    http_cached_finish($cache->cache, $js);
}
