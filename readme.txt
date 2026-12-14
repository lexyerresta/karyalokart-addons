=== Karyalokart Addons for Elementor ===
Contributors: karyalokart
Tags: elementor, travel, tour, pricing table, whatsapp
Requires at least: 6.5
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Six Elementor widgets for travel and small-business sites: Tour Card, Tour Grid, Tour Itinerary, Destination Gallery, Pricing Table and WhatsApp CTA.

== Description ==

Karyalokart Addons adds a **Karyalokart** category to the Elementor panel with six widgets, each marked with a small "KL" in the panel so you can tell them apart from other widgets. The mark appears only in the editor, never on your site. The widgets work with the free version of Elementor.

**Travel and tourism**

* **Tour Card**: one tour with photo, destination, duration, short description, starting price and a link.
* **Tour Grid**: a catalogue of tours you enter by hand, with separate column counts for desktop, tablet and mobile. The first tour can be featured across the full row.
* **Tour Itinerary**: a day-by-day plan shown as a vertical timeline, stacked day sections, or an accordion.
* **Destination Gallery**: a photo grid from your Media Library, with an optional on-page viewer that works with the keyboard.

**Business and marketing**

* **Pricing Table**: one package or plan with price, billing period and an included / not included list. Place several side by side to compare them.
* **WhatsApp CTA**: a button that opens a WhatsApp chat with your number and an optional pre-filled message.

**How the widgets look**

The widgets take their fonts and colors from your theme and Elementor Global Fonts and Colors. The plugin does not load any web fonts and does not add a brand color. Every color, font, spacing and border can be changed in each widget's Style tab.

**What the plugin does not do**

It does not take bookings or payments, store visitor data, call external services, or add tracking. Empty fields stay hidden: no sample tours, prices, ratings or reviews are added for you.

**Turning widgets off**

Go to **Dashboard > Karyalokart Addons** to turn off widgets you do not use. A turned-off widget disappears from the Elementor panel and its CSS and JavaScript are not loaded.

== Installation ==

1. Install and activate the free **Elementor** plugin.
2. In WordPress go to **Plugins > Add New Plugin > Upload Plugin**, choose `karyalokart-addons-1.0.0.zip` and click **Install Now**.
3. Click **Activate**.
4. Open a page with Elementor and search the panel for "Karyalokart", or scroll to the **Karyalokart** category.

== Frequently Asked Questions ==

= Do I need Elementor Pro? =

No. All six widgets work with the free Elementor plugin.

= My WhatsApp button does not appear on the page. =

The button stays hidden until the number is valid. Start with the country code and leave out the leading 0 of the local number, for example `62 812 ...` for an Indonesian mobile number. In the Elementor editor the widget shows a message explaining what to fix.

= Where do the gallery alt text and captions come from? =

From each image in the Media Library. Edit the image there and the gallery updates everywhere the image is used.

= Can the Tour Grid load tours automatically from posts? =

Not in this version. Tours are entered in the widget. See Known limitations.

== Known limitations ==

* Tour Grid uses tours typed into the widget. There is no custom post type or query support.
* Tour Itinerary has one "time or activity summary" line per day instead of a nested list of activities. Elementor nested repeaters were left out until they can be tested as stable.
* Pricing Table shows one plan per widget. To show plans side by side at equal width and height, put them in one Elementor container with direction Row and align items Stretch, and set each widget's Size to Grow.
* The gallery viewer needs a browser with the HTML `<dialog>` element. In older browsers the images open as plain image files instead.
* Tested only with the versions listed in the Changelog; older WordPress, PHP and Elementor versions are untested.

== Changelog ==

= 1.0.0 =
* First release: Tour Card, Tour Grid, Tour Itinerary, Destination Gallery, Pricing Table and WhatsApp CTA.
* Widget Manager under Dashboard > Karyalokart Addons.
* Tested with WordPress 6.9.4 and 7.2, Elementor 3.20.0 and 4.4.3, PHP 8.3, and the Hello Elementor and Twenty Twenty-Five themes. PHP files also pass a syntax check on PHP 7.4; the plugin was not run on PHP 7.4.
