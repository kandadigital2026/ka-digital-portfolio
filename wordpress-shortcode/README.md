# Wordpress Shortcode

Internal K&A Digital demonstration with fictional inputs.

Copy this folder into wp-content/plugins on a test WordPress instance, activate Reviewed Information Shortcode, and use [bob_info] in a test page. The shortcode escapes the approved text from content.json. Deactivate the plugin to remove the shortcode. Test on staging first.

Runtime check on WordPress 7.1.5 and PHP 8.3 with disposable MariaDB 11.4 verified activation, rendering, escaping of markup from the content file, and removal of the shortcode on deactivation.
