<?php
/**
 * Deprecated location. This file moved to new/inc/db/defaults/class-ht-ctc-defaults-greetings.php in 4.48.
 *
 * Kept so a file cached from 4.47 or older (opcache without timestamp checks, or an
 * update copied over FTP or a deploy tool) still loads the real file. Nothing in this
 * version includes it. If the new file is not there yet (a half-copied update), this
 * loads nothing, and the 4.47 callers already check that the class exists.
 *
 * todo: remove after a few releases.
 *
 * @deprecated 4.48
 * @package Click_To_Chat
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( is_readable( HT_CTC_PLUGIN_DIR . 'new/inc/db/defaults/class-ht-ctc-defaults-greetings.php' ) ) {
	include_once HT_CTC_PLUGIN_DIR . 'new/inc/db/defaults/class-ht-ctc-defaults-greetings.php';
}
