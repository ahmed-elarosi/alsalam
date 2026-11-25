AL SALAM VEREIN – WordPress Theme
=================================

INSTALL
1. WordPress admin > Appearance > Themes > Add New > Upload Theme > alsalam-theme.zip > Activate.
2. Settings > Permalinks > choose anything other than "Plain" and click Save
   (this makes /en/, /ar/ and /tr/ work).
3. Edit organisation data (address, IBAN, tax no., hero image, social links):
   inc/config.php
4. Edit text: inc/i18n.php (German, English, Arabic, Turkish blocks).
   Turkish is Lorem ipsum until you replace it.
5. Create two normal WordPress pages with the slugs "impressum" and "datenschutz"
   (legally required in Germany). Footer links already point to them.
6. Optional: upload your logo under Appearance > Customize > Site Identity.

LANGUAGES
  /      German      /en/  English      /ar/  Arabic (RTL)      /tr/  Turkish

PRAYER TIMES
  Removed from the home page. The "Gebetszeiten" nav button (and footer link) opens a popup;
  the Mawaqit iframe loads only on first click.

SEO
  Built in: title, meta description, canonical, hreflang (de/en/ar/tr/x-default), Open Graph,
  Twitter card, JSON-LD (Mosque/NGO). Auto-disabled if Yoast / Rank Math / AIOSEO is active.
