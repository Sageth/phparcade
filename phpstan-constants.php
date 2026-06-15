<?php
/**
 * Analysis-only stub for PHPStan.
 *
 * cfg.php defines these constants at runtime, but it cannot be loaded during
 * static analysis because it connects to the database. This file mirrors those
 * define() calls with placeholder values so PHPStan can resolve the constants.
 * It is referenced via `scanFiles` in phpstan.neon and is never executed.
 */

define('INST_DIR', '/');
define('IMG_DIR', '/img/');
define('IMG_DIR_NOSLASH', '/img');
define('SITE_URL', 'https://example.com/');
define('CHARSET', 'UTF-8');
define('EXT_IMG', '.webp');
define('EXT_IMG_MIMETYPE', 'image/webp');
define('FONT_AWESOME_KIT', '');
define('GRAVATAR_URL', 'https://www.gravatar.com/avatar/');
define('IMG_URL', 'https://example.com/img/');
define('SITE_META_DESCRIPTION', '');
define('SITE_META_KEYWORDS', '');
define('SITE_META_TITLE', '');
define('SITE_THEME_URL', '');
define('SITE_THEME_PATH', '');
define('SITE_URL_ADMIN', 'https://example.com/Zdmin/');
define('SWF_DIR', '/swf/');
define('SWF_URL', 'https://example.com/swf/');
define('TOP_SCORE_COUNT', 10);

define('P_ADID', ':adid');
define('P_CONTENT', 'content');
define('P_DESCRIPTION', 'description');
define('P_GAMES', 'Games');
define('P_KEYWORDS', 'keywords');
define('P_LOCATION', 'location');
define('P_NAME', '%name%');
define('P_SCORE', 'score');
define('P_TITLE', 'title');

define('CSS_BOOTSTRAP_ADMIN', '');
define('CSS_BOOTSTRAP_ADMIN_SRI', '');
define('JS_BOOTSTRAP_ADMIN', '');
define('JS_BOOTSTRAP_ADMIN_SRI', '');
define('CSS_BOOTSTRAP_TOGGLE', '');
define('CSS_BOOTSTRAP_TOGGLE_SRI', '');
define('JS_BOOTSTRAP_TOGGLE', '');
define('JS_BOOTSTRAP_TOGGLE_SRI', '');
define('CSS_INPUTCOLORS', '');
define('JS_GOOGLE_RECAPTCHA', '');
define('JS_JQUERY', '');
define('JS_JQUERY_SRI', '');
define('JS_JQUERY_UI', '');
define('JS_JQUERY_UI_SRI', '');
define('JS_LAZYLOAD', '');
define('JS_LAZYLOAD_SRI', '');
define('JS_SWFOBJECT', '');
define('JS_SWFOBJECT_SRI', '');
define('JS_TABLESORT', '');
define('JS_TABLEFILTER', '');
define('URL_FACEBOOK', 'https://www.facebook.com/');
define('URL_GITHUB', 'https://github.com/');
define('URL_GITHUB_PHPARCADE', 'https://github.com/Sageth/phpArcade/');
define('URL_TWITTER', 'https://www.twitter.com/');
define('CSS_DANGER', 'danger');
define('CSS_SUCCESS', 'success');
