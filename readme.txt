=== Hidden Login Page ===
Contributors: famaserver
Donate link: https://famaserver.com/
Tags: security, login, hide login, brute force, wp-admin
Requires at least: 5.0
Tested up to: 6.8
Stable tag: 1.0.1
Requires PHP: 7.2
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Hide your WordPress login page by changing the wp-login.php URL to prevent brute force attacks and improve security.

== Description ==

**Hidden Login Page** allows you to easily change your WordPress login page URL and hide the default `wp-login.php` and `wp-admin` paths. This significantly improves your site's security by preventing automated brute force attacks.

= Why Use This Plugin? =

* 🔒 **Enhanced Security:** Prevent brute force attacks on your login page
* 🚫 **Hide wp-login.php:** Hackers can't find your login page
* ⚡ **Lightweight & Fast:** No impact on site performance
* 🎨 **Simple Interface:** Easy to configure with user-friendly settings
* 🌐 **RTL Support:** Full support for right-to-left languages
* ✅ **Universal Compatibility:** Works with all popular plugins and themes

= Key Features =

* Quick and easy login URL customization
* Automatic blocking of `wp-login.php`
* Block unauthorized access to `wp-admin`
* Display custom 404 page for blocked URLs
* Compatible with WordPress subdirectory installations
* Multisite network support
* Automatic conflict detection with other security plugins
* No complex configuration required
* Clean, standards-compliant code following WordPress.org guidelines

= How It Works =

1. Install and activate the plugin
2. Go to `Settings > Custom Login URL`
3. Choose a unique URL for your login page (e.g., `my-secret-login`)
4. Save settings
5. Only you can access your site through the new URL!

= Security Features =

This plugin is built with security best practices:
* Full sanitization and escaping of all inputs/outputs
* Protection against SQL Injection
* Protection against XSS attacks
* Nonce verification for all forms
* Code reviewed with official WordPress Plugin Check

= Compatibility =

✅ PHP 7.2 to 8.3
✅ WordPress 5.0 to 6.8+
✅ WooCommerce
✅ Elementor
✅ All popular plugins

= Support =

For bug reports, feature requests, or support:
* Website: [FamaServer.com](https://famaserver.com/)
* WordPress.org Support Forum

= Useful Links =

* [Plugin Homepage](https://famaserver.com/)
* [GitHub Repository](https://github.com/famaserver/hidden-login-page/)

== Installation ==

= Automatic Installation =

1. Go to `Plugins > Add New`
2. Search for "Hidden Login Page"
3. Click `Install Now`
4. Activate the plugin
5. Go to `Settings > Custom Login URL`

= Manual Installation =

1. Download the plugin ZIP file
2. Go to `Plugins > Add New > Upload Plugin`
3. Choose the file and upload
4. Activate the plugin
5. Go to `Settings > Custom Login URL`

= FTP Installation =

1. Extract the plugin files
2. Upload the `hidden-login-page` folder to `/wp-content/plugins/`
3. Activate the plugin from the `Plugins` menu
4. Go to `Settings > Custom Login URL`

= Initial Setup =

1. Navigate to `Settings > Custom Login URL`
2. Enter a unique slug in the `Custom Login URL` field (e.g., `my-secret-login-2024`)
3. Click `Save Settings`
4. **Important: Write down your new login URL!**
5. Test by logging out and accessing the new URL

== Frequently Asked Questions ==

= What if I forget my new login URL? =

Don't worry! You can connect to your server via FTP or cPanel and rename the plugin folder from `hidden-login-page` to `hidden-login-page-disabled`. Then you can access wp-login.php normally.

= Is this plugin compatible with WooCommerce? =

Yes, it's fully compatible. The WooCommerce My Account page works without any issues.

= Does it work with caching plugins? =

Yes, but after changing the login URL, make sure to clear your browser cache and site cache.

= Does it work with WordPress in a subdirectory? =

Yes! This plugin is specifically designed to work with subdirectory installations (e.g., `example.com/wp/`).

= Will it affect my site's performance? =

No, the plugin is very lightweight and has no negative impact on performance.

= Does it work with Multisite? =

Yes, it's compatible with WordPress Multisite networks.

= Will it conflict with other security plugins? =

If other security plugins (like Wordfence or iThemes Security) have "Hide Login" features enabled, you should disable them. The plugin will automatically warn you if it detects potential conflicts.

= Can I change the login URL multiple times? =

Yes, you can change it as many times as you want.

= Which words cannot be used as a login URL? =

WordPress reserved words like: `wp-admin`, `wp-login`, `admin`, `login`, `dashboard` cannot be used.

= How do I uninstall the plugin? =

Simply deactivate it from the plugins menu. After deactivation, you can access wp-login.php again.

= Is the code open source? =

Yes, this plugin is completely free and open-source under the GPL v2 license.

= What languages are supported? =

The plugin is translation-ready and supports any language. Currently includes:
* English (default)
* Persian/Farsi (فارسی)
* Ready for translation to any language via WordPress.org

== Screenshots ==

1. Plugin settings page - Configure custom login URL
2. Current login URL display and usage guide
3. Plugin list with direct settings link
4. Conflict warning with other security plugins
5. 404 page for old URLs (wp-login.php)

== Changelog ==

= 1.0.1 - 2025-10-30 =
* Renamed plugin to Hidden Login Page
* Improved documentation and descriptions
* Prepared for public release
* Updated readme with English translations

= 1.0.0 - 2025-10-30 =
* Initial release
* Custom login URL functionality
* Automatic blocking of wp-login.php and wp-admin
* User-friendly settings page
* Compatible with PHP 7.2 to 8.3
* Tested with WordPress 6.8
* Standards-compliant code following WordPress.org guidelines
* Full security implementation with sanitization and escaping
* Multisite support
* Subdirectory installation support

== Upgrade Notice ==

= 1.0.1 =
Improved plugin name and documentation. Update recommended for better international compatibility.

= 1.0.0 =
Initial release with all core features.

== Additional Info ==

= License =
This plugin is released under the GPL v2 or later license.

= Copyright =
Copyright (C) 2025 FamaServer
This program is free software; you can redistribute it and/or modify it under the terms of the GNU General Public License as published by the Free Software Foundation.

= Support Development =
If you find this plugin helpful, please:
* ⭐ Give us a 5-star rating
* 💬 Write a review on WordPress.org
* 🌐 Recommend it to friends
* ☕ Support us via [FamaServer](https://famaserver.com/)

== Privacy Policy ==

This plugin does not:
* Collect any user data
* Send data to external servers
* Use cookies (except WordPress defaults)
* Track users

Your privacy is important to us. This plugin operates entirely on your server.

== Credits ==

Developer: FamaServer Team
Website: [FamaServer.com](https://famaserver.com/)

Thanks to everyone who contributed to the development of this plugin.

== Translations ==

The plugin is ready for translation:
* POT file included in `/languages/` directory
* Translation-ready with proper text domain
* Contribute translations at [translate.wordpress.org](https://translate.wordpress.org/)

== Technical Details ==

= Requirements =
* WordPress 5.0 or higher
* PHP 7.2 or higher
* No additional PHP extensions required

= Browser Support =
* Chrome/Edge (latest)
* Firefox (latest)
* Safari (latest)
* Opera (latest)

= Server Compatibility =
* Apache (with mod_rewrite)
* Nginx
* LiteSpeed
* Microsoft IIS (with URL Rewrite)

= Tested With =
* WordPress 6.4, 6.5, 6.6, 6.7, 6.8
* PHP 7.4, 8.0, 8.1, 8.2, 8.3
* WooCommerce 8.0+
* Elementor 3.18+
* Popular security plugins

== Support ==

Need help? We're here for you:
* 🌐 Website: https://famaserver.com/
* 💬 Community Forum: WordPress.org support forum
* 📧 Contact: Via WordPress.org forum or website contact form
