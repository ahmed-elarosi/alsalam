AL SALAM VEREIN – WordPress Theme
=================================

INSTALL
1. WordPress admin > Appearance > Themes > Add New > Upload Theme > alsalam-theme.zip > Activate.
2. Settings > Permalinks > choose anything other than "Plain" and click Save
   (this makes /en/, /ar/ and /tr/ work).
3. Edit organisation data (address, PayPal URL, tax no., hero image, social links):
   inc/config.php  – set paypal_url to your PayPal.Me / donate link.
4. Edit text: inc/i18n.php (German, English, Arabic, Turkish blocks).
5. Create two normal WordPress pages with the slugs "impressum" and "datenschutz"
   (legally required in Germany). Footer links already point to them.
6. Optional: upload your logo under Appearance > Customize > Site Identity.

LOCAL DEVELOPMENT (Docker)
1. From this theme folder: docker compose up -d
2. Open http://localhost:8080 and finish the WordPress install wizard.
3. Appearance > Themes > activate “Al Salam Verein”.
4. Settings > Permalinks > anything except Plain > Save.
5. Edit theme files in this folder; they are mounted live into the container.
6. To refresh WordPress core to the latest image:
     docker compose pull && docker compose up -d

LANGUAGES
  /      German      /en/  English      /ar/  Arabic (RTL)      /tr/  Turkish

PRAYER TIMES
  Removed from the home page. The "Gebetszeiten" nav button (and footer link) opens a popup;
  the Mawaqit iframe loads only on first click.

SEO
  Built in: title, meta description, canonical, hreflang (de/en/ar/tr/x-default), Open Graph,
  Twitter card, JSON-LD (Mosque/NGO). Auto-disabled if Yoast / Rank Math / AIOSEO is active.
