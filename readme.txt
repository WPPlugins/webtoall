=== WebToAll ===
Contributors: webtoallorg
Tags: accessibility, a11y, widget, font size, contrast
Requires at least: 6.3
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Adds the WebToAll accessibility widget to your site with one pasted code. No theme editing, no extra code plugin.

== Description ==

WebToAll gives each visitor a panel where they choose how your pages look for them: text size, contrast, spacing and more. Their choices stay in their own browser.

This plugin is the shortest way to put the widget on a WordPress site. You paste your site's install code once, on one settings page, and the plugin adds a single script tag to the public pages of your site. That is all it does.

* One settings page under Settings, WebToAll.
* The tag is the same one WebToAll's install guides show: the widget's address, your site code and `async`. The plugin adds nothing else to your pages, no inline script, no comment and no credit link.
* Load it in the header or in the footer.
* Nothing is added to the WordPress admin, the login page or the REST API.
* The plugin makes no request of its own, sets no cookie and has no tracking.
* Deleting the plugin removes its one saved setting.

WebToAll (https://webtoall.org) is a subscription service with a free plan. The plugin has no locked features and no trial period: what the panel offers on your site is chosen in the WebToAll dashboard, not in WordPress. You need a site code from your WebToAll account, which you find in the dashboard under Sites.

Translations are provided by the WordPress.org community through translate.wordpress.org.

== Installation ==

1. In WordPress, go to Plugins, then Add New, search for WebToAll, then Install Now and Activate.
2. Go to Settings, then WebToAll.
3. Paste your site's install code. You can paste the whole code from the dashboard or only the id, which starts with "s".
4. Choose where to load it and save the changes.
5. Open your site. The widget's button appears on the page.

On WordPress.com, plugins are available on the Personal plan and above.

== Frequently Asked Questions ==

= Where do I find my site code? =

In your WebToAll dashboard, under Sites. Every site has its own code. You can paste the whole `<script>` line or only the id.

= Does the widget set cookies? =

No. It keeps the visitor's own panel choices in the browser (local storage and session storage) and sets no cookie. If a consent plugin blocks third party scripts by domain, allow webtoall.org so the widget can load.

= A caching or optimization plugin moved or removed the script. =

Some plugins combine, delay or defer scripts. Exclude `webtoall.org/widget.min.js` in that plugin's settings, then clear its cache.

= Does the plugin send data anywhere? =

The plugin itself makes no request from your server or your admin. The visitor's browser loads the widget from webtoall.org. What that sends is listed under External services below.

= Does it work on a multisite network? =

Yes. Each site of the network sets its own code. There are no network wide settings.

= The panel shows a link to WebToAll. Can I remove it? =

On the Free plan the panel shows the full WebToAll header lock-up and a footer link to WebToAll. On the Pro plan it uses a compact header mark and a smaller footer link. Plus, Agência Silver and Agência Gold remove attribution completely. The link is part of the service, not of the plugin. The plugin itself adds no credit anywhere.

= How do I turn it off? =

Clear the site code and save, or deactivate the plugin. Deleting the plugin also removes its saved setting.

== Screenshots ==

1. The settings page, with the site code field and the notice about what the widget does.
2. A site with the accessibility panel open and text size raised (shown on the Pro plan, with compact header branding and smaller footer attribution; the Free plan includes the full WebToAll header lock-up).
3. The panel with dark contrast and the dyslexia-friendly font turned on (shown on the Pro plan; all accessibility controls shown are available on every plan).

== Changelog ==

= 1.0.0 =
* First release.

== External services ==

This plugin connects your site's visitors to the WebToAll service so that the widget can load and work. The service is WebToAll, https://webtoall.org. Terms of use: https://webtoall.org/termos. Privacy policy: https://webtoall.org/privacidade.

**What is loaded and when.** On every public page of your site, once a site code is saved, the visitor's browser downloads the widget from `https://webtoall.org/widget.min.js` and its panel files from `https://webtoall.org/w/c/`. It also requests this site's widget settings from `https://webtoall.org/api/widget/<site code>`.

**What is sent.**

* With every settings request: the site code and the host name of the page.
* Once per browser session for each page: the page's path, without its query string or fragment, to `https://webtoall.org/api/widget/<site code>/page-seen`. This is an inventory of which pages exist on the site. It is not a visit count.
* After a visitor has opened the panel: anonymous counts of panel opens, which tools were turned on, the panel language and whether it was a phone or a computer, to `https://webtoall.org/api/widget/<site code>/events`.
* No cookie and no visitor identifier. As with any web request, WebToAll's servers see the visitor's IP address. It is not stored.

**What is not sent.** Nothing is sent from the WordPress admin or from your server. The plugin makes no HTTP request of its own.

**Branding and attribution.** On the Free plan, the widget's panel shows the full WebToAll header lock-up and a footer link to WebToAll. On the Pro plan, it uses a compact header mark and a smaller footer link. Plus, Agência Silver and Agência Gold remove attribution completely. The link belongs to the service. The plugin adds no credit or link to your site, and the settings page tells you about it before you save.
