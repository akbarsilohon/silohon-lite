<?php
/**
 * Global variable Silohon Lite
 * 
 * @package silohon-lite
 * 
 * @link https://github.com/akbarsilohon/silohon-lite
 * 
 * @author Akbar Silohon
 */

define('SLT_NAME', 'Silohon Lite');
define('SLT_DIR', get_template_directory());
define('SLT_URL', get_template_directory_uri());
define('SLT_LOAD', SLT_URL . '/assets/image/lazy.webp');

if(is_admin()){
    require_once 'admin/index.php';
}

require_once 'func/enqueue.php';
require_once 'func/theme.php';
require_once 'func/unregister.php';