=== Nexura Logo Showcase ===
Contributors: nexurasecurity, freemius
Tags: logo showcase, logo slider, logo carousel, client logos, elementor
Requires at least: 6.3
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.1.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Show client, partner, and sponsor logos in a responsive grid or carousel. Includes a block, an Elementor widget, and a shortcode.

== Description ==

**Nexura Logo Showcase** adds a client logo grid or logo carousel to any WordPress page in a few clicks. Use it for client logos, partner logos, sponsor logos, "As seen on" press logos, and brand logos, without editing theme files.

Add your logos once, then place them anywhere with the **Logo Showcase block**, the **Elementor widget**, or the `[nexura_logo_showcase]` shortcode (works in Gutenberg, WPBakery, Divi, Beaver Builder, Bricks, classic widgets, and any theme). The **Shortcode Generator** shows a live preview in desktop, tablet, and phone frames before you publish.

= Free features =

* **Logo grid**: a fixed, responsive grid of client logos
* **Logo slider / logo carousel** powered by the bundled Swiper library: arrows in 4 positions, pagination dots, autoplay, speed, and direction
* **Gutenberg block** with live preview in the editor
* **Elementor widget** with every option, including responsive columns
* **Shortcode generator** with a live desktop, tablet, and phone preview
* **Responsive columns**: set desktop, tablet, and mobile columns separately
* **3 card styles**: grayscale to color, clean border, glassmorphism
* **5 box shadows** and solid, dashed, dotted, or double borders with any color
* **Logo order**: set a custom order with the Order field, or sort by date, title, or random
* **Logo groups**: put logos in groups (Clients, Partners, Sponsors) and show one group per showcase
* **Clickable logos**: optional link per logo, opened safely in a new tab
* **Unlimited logos**
* **Accessible**: image alt text falls back to the logo name, links have screen-reader labels, keyboard focus styles, and autoplay stops for visitors who prefer reduced motion
* **Fast**: CSS and JavaScript only load on pages that show logos, and the slider script only loads for sliders
* Translation ready

= Pro features =

**Nexura Logo Showcase Pro** is an optional paid upgrade, available from **Logo Showcase > Shortcode Generator > See Pro plans** inside the plugin. Everything in the free list above stays free. Pro adds:

* **Marquee ticker**: a smooth, continuous, infinite logo scroll with speed, direction, and pause-on-hover
* **Bulk Add Logos**: pick many images in the Media Library and create a logo for each in one click
* **4 extra card styles**: Neumorphism, 3D hover lift, Dark neon glow, and Stripe card
* **Group filter tabs** above the logo grid, so visitors can filter logos by group
* **Logo name tooltips** on hover and keyboard focus
* **Logo click tracking** with a sortable Clicks column in the logo list
* Premium email support and automatic updates

= Third-party library =

The logo carousel uses [Swiper](https://swiperjs.com/) 14.3.0, bundled in this plugin under the MIT license. Source: https://github.com/nolimits4web/swiper

= External services =

This plugin uses the [Freemius](https://freemius.com/) SDK for an optional opt-in to usage diagnostics, for license management, and for the Pro checkout. Nothing is sent until an administrator explicitly opts in on the Freemius screen, or buys or activates Pro. After opt-in, Freemius may receive the site URL, site language, admin name and email, plugin version, WordPress version, and PHP version.

* Terms of use: https://freemius.com/terms/
* Privacy policy: https://freemius.com/privacy/

Every feature in this plugin is fully functional for free. No built-in functionality is locked, time-limited, or restricted behind a license key.

Deleting the plugin removes its logos, groups, settings, and Freemius data for this product. Deactivating the plugin keeps them.

== Installation ==

1. In WordPress, go to **Plugins > Add New Plugin**, search for **Nexura Logo Showcase**, then click **Install Now** and **Activate**. Or upload the `nexura-logo-showcase` folder to `/wp-content/plugins/`.
2. Go to **Logo Showcase > Add New**. Enter the logo name, set the **Logo Image**, and optionally add a link. Use **Page Attributes > Order** to control the order.
3. Optionally create groups under **Logo Showcase > Groups** (for example Clients and Partners).
4. Show the logos:
   * **Block editor**: add the **Logo Showcase** block.
   * **Elementor**: search for **Logo Showcase** and drop the widget on the page.
   * **Anything else**: open **Logo Showcase > Shortcode Generator**, choose your options, and copy the shortcode.

= Shortcode examples =

Show every logo in a grid:

`[nexura_logo_showcase]`

Client logo carousel with glassmorphism cards and arrows inside:

`[nexura_logo_showcase group="clients" style="style-3" layout="slider" columns="5" tablet_columns="3" mobile_columns="2" autoplay_speed="2500" arrows="true" arrow_position="inside" dots="true"]`

Partner logos in title order, 6 per row, 80px high:

`[nexura_logo_showcase group="partners" columns="6" orderby="title" order="ASC" logo_height="80px"]`

= Shortcode parameters =

* `group` - Logo group slug. Default: all groups.
* `limit` - How many logos to show. `-1` shows all logos (up to 500).
* `orderby` - `menu_order` (the Order field), `date`, `title`, or `rand`. Default: `menu_order`.
* `order` - `ASC` or `DESC`. Default: `ASC`.
* `style` - Card style, `style-1` through `style-3`. Default: `style-1`.
* `box_shadow` - `none`, or `shadow-1` through `shadow-5`. Default: `none`.
* `border_type` - `none`, `solid`, `dashed`, `dotted`, or `double`. Default: `none`.
* `border_width` - 1 to 10. Default: 1.
* `border_color` - Hex color. Default: `#e3e8ee`.
* `layout` - `grid` or `slider`. Default: `grid`.
* `columns` - Desktop columns, 1 to 10. Default: 4.
* `tablet_columns` - 1 to 8. Default: 3.
* `mobile_columns` - 1 to 6. Default: 2.
* `logo_height` - `auto`, or a size such as `80px`. Default: `auto`.
* `arrows` - `true` or `false`. Slider only. Default: `true`.
* `arrow_position` - `outside`, `inside`, `top-right`, or `bottom-center`. Default: `outside`.
* `dots` - `true` or `false`. Slider only. Default: `true`.
* `autoplay` - `true` or `false`. Slider only. Default: `true`.
* `autoplay_speed` - Delay in milliseconds, from 200 to 20000. Default: 3000.
* `direction` - `left` or `right`. Default: `left`.

Pro adds `layout="marquee"`, `style-4` to `style-7`, and the `marquee_speed`, `pause_on_hover`, `filter_tabs`, `tooltip`, and `track_clicks` parameters.

== Frequently Asked Questions ==

= How do I add a logo slider in WordPress? =
Add your logos under **Logo Showcase > Add New**. Then add the **Logo Showcase** block (or the Elementor widget) and set **Layout Type** to **Slider**. With other builders, use `[nexura_logo_showcase layout="slider"]`.

= How do I display client logos in a grid? =
Leave the layout on **Grid**, or use `[nexura_logo_showcase layout="grid"]`. Choose how many columns to show on desktop, tablet, and mobile.

= Is there a Gutenberg block? =
Yes. Search for **Logo Showcase** in the block inserter. The block shows a live preview and has the same options as the shortcode.

= Does this logo showcase work with Elementor? =
Yes. Elementor gets a native **Logo Showcase** widget with layout, card styles, responsive columns, and slider controls.

= Does it work with WPBakery, Divi, Beaver Builder, or Bricks? =
Yes. Paste the `[nexura_logo_showcase]` shortcode into a text or shortcode module.

= How do I change the order of logos? =
Edit a logo and set **Page Attributes > Order**. Lower numbers show first. You can also sort by date, title, or at random with the `orderby` option.

= Can I show only one group of logos? =
Yes. Assign logos to a group, then pick that group in the block or widget, or set the `group` shortcode attribute to the group's slug, for example `group="clients"`.

= Can I link each logo to a website? =
Yes. Edit a logo and set the optional target URL. Links open in a new tab with `rel="noopener noreferrer"`.

= Can I upload many logos at once? =
With Pro, open **Logo Showcase > Bulk Add Logos**, select many images from the Media Library, and a logo is created for each one.

= How many logos can I add? =
Unlimited. A single showcase displays up to 500 logos.

= Is the logo carousel responsive? =
Yes. Set different column counts for desktop, tablet, and mobile. The admin preview includes live phone and tablet frames.

= Why does nothing show on my page? =
The showcase is hidden from visitors when there are no published logos in the selected group. Logged-in editors see a "No logos found" message instead. Check that your logos are published and have a Logo Image.

= What happens to my logos if I delete the plugin? =
Deleting the plugin removes logos, groups, and plugin settings. Deactivating it keeps them.

= Does the plugin connect to an external service? =
Only after an administrator opts in to Freemius, or when Pro is purchased or activated. See External services above.

== Screenshots ==

1. Shortcode generator building a client logo grid with live preview
2. Mobile preview of the responsive logo showcase
3. Tablet preview of the logo carousel
4. Glassmorphism card style for partner logos
5. Dark neon card style with glow on hover (Pro)
6. Logo slider with bottom-center arrows and dots
7. Logo Showcase block in the block editor
8. Group filter tabs and logo tooltips (Pro)
9. Infinite marquee logo ticker (Pro)
10. Logo list with thumbnail, custom order and click count columns (click tracking is Pro)

== Changelog ==

= 1.1.0 =
* New: Logo Showcase block for the block editor, with live preview.
* New: Logo order. Use the Order field, or sort by date, title, or random (`orderby` and `order` parameters).
* New: Logo thumbnail and Order columns in the logo list, and a Shortcode Generator link on the Plugins screen.
* Fix: The Inside, Top Right, and Bottom Center arrow positions had no styles in the free version.
* Fix: Turning off arrows, dots, or autoplay in the Elementor widget had no effect.
* Fix: Sliders were rebuilt on every window resize, which caused flicker and lost position on phones.
* Fix: Sliders no longer show one huge logo for a moment before loading.
* Fix: Visitors no longer see a "No logos found" message on pages with an empty group.
* Fix: Arrow icon size and colors for Swiper 14.
* Improved: Image alt text falls back to the logo name, links have screen-reader labels, and keyboard focus is visible.
* Improved: Autoplay and hover motion stop for visitors who prefer reduced motion.
* Improved: Copy Shortcode uses the modern clipboard API, and the generator works with the keyboard.
* Improved: Tested with WordPress 7.2.
* Pro: Marquee ticker layout, group filter tabs, tooltips, and click tracking.

= 1.0.0 =
* Initial release on WordPress.org.

== Upgrade Notice ==

= 1.1.0 =
Adds a Logo Showcase block and logo ordering, and fixes arrow positions and Elementor switches. Recommended for all users.
