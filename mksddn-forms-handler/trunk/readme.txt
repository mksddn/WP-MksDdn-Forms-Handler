=== MksDdn Forms Handler ===
Contributors: mksddn
Tags: forms, telegram, google-sheets, rest-api, form-handler
Requires at least: 5.3
Tested up to: 7.2
Requires PHP: 8.0
Stable tag: 2.8.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Advanced form processing system with REST API support, Telegram notifications, and Google Sheets integration.

== Description ==

MksDdn Forms Handler is a powerful and flexible form processing plugin that allows you to create and manage forms with multiple delivery methods. Perfect for websites that need reliable form handling with modern integrations.

= Key Features =

* **Multiple Delivery Methods**: Send form submissions via email, Telegram, Google Sheets, or store in WordPress admin
* **REST API Support**: Submit forms via AJAX or REST API endpoints
* **Telegram Integration**: Instant notifications to Telegram channels
* **Google Sheets Integration**: Automatically save submissions to Google Sheets
* **Custom Post Types**: Dedicated forms and submissions management
* **Security First**: Built-in validation, sanitization, and security measures
* **Developer Friendly**: Clean code structure with proper namespacing

= Use Cases =

* Contact forms with multiple delivery options
* Lead generation forms with instant notifications
* Data collection forms with Google Sheets backup
* Custom forms with REST API integration

= Technical Features =

* WordPress 5.3+ compatible (tested up to 7.1)
* PHP 8.0+ required
* GPL v2+ licensed
* Clean, maintainable code
* Proper error handling
* Extensible logging via WordPress action hooks

Developer documentation, REST API reference, field types, and external services are in the FAQ section below.

== Installation ==

1. Upload the plugin files to the `/wp-content/plugins/mksddn-forms-handler` directory, or install the plugin through the WordPress plugins screen directly.
2. Activate the plugin through the 'Plugins' screen in WordPress
3. Use the **Forms** and **Submissions** admin menus to create forms and review submissions
4. Use the shortcode `[mksddn_fh_form id="form_id"]` or `[mksddn_fh_form slug="form-slug"]` to display forms on your pages

== Frequently Asked Questions ==

= How do I create my first form? =

1. Go to Forms > Add New in your WordPress admin
2. Fill in the form title and description
3. Configure the form settings in the meta box
4. Add form fields in JSON format
5. Set up delivery methods (email, Telegram, Google Sheets)
6. Publish the form and use the shortcode to display it

= How do I set up Telegram notifications? =

1. Create a Telegram bot using @BotFather
2. Get your bot token
3. Find your chat ID using one of these methods:
   * **Method 1 - Using getUpdates API**: Send a message to your bot (e.g., `/start`), then call:
     ```
     https://api.telegram.org/bot{your_bot_token}/getUpdates
     ```
     Look for the `"chat"` object in the JSON response and find the `"id"` field. Note: Group chat IDs are typically negative numbers.
   * **Method 2 - Using helper bots**: Add @userinfobot, @ShowJsonBot, or @getidsbot to your chat - they will display the chat ID automatically
   * **Method 3 - For groups**: Add your bot to the group, send a message, then use getUpdates API to retrieve the group chat ID
4. Add the bot token and chat IDs in the form settings
5. Enable "Send to Telegram" option

**Custom Telegram Templates:**
You can create custom templates for Telegram notifications with placeholders:
* System placeholders: `{form_title}`, `{date}`, `{time}`, `{datetime}`, `{page_url}`
* Field placeholders: `{field:field_name}` for field value, `{field_label:field_name}` for field label
* Supports HTML formatting: `b`, `i`, `u`, `s`, `code`, `pre`, `a`
Enable "Use Custom Template" in Telegram settings and enter your template in the textarea.

= How do I integrate with Google Sheets? =

1. Set up Google Sheets API credentials
2. Create a spreadsheet and get the ID from the URL
3. Configure the sheet name and API credentials
4. Enable "Send to Google Sheets" option

= Can I use this with custom themes? =

Yes! The plugin is designed to work with any WordPress theme. Forms are displayed using shortcodes and can be styled with CSS.

= Is the plugin secure? =

Yes, the plugin includes comprehensive security measures:
* Input validation and sanitization
* Nonce verification
* Capability checks
* Rate limiting protection
* SQL injection prevention

= Can I submit forms via AJAX? =

Yes! The plugin provides REST API endpoints for AJAX form submissions. Check the REST API section for details.

= Can I use custom forms from my theme without configuring fields? =

Yes! Enable "Accept any fields from frontend" in form settings (Advanced Settings section). This allows submitting any field names without defining them in Fields Configuration - perfect for custom forms where you control the HTML. All fields are still sanitized, but type validation is skipped. You can also use the `mksddn_fh_allowed_fields` filter in your theme's functions.php to dynamically allow specific fields or all fields (`return ['*']`).

= Can I redirect users after form submission? =

Yes! Configure a redirect URL in form settings (Display tab). You can use:
* Absolute URLs (same domain only for security)
* Relative paths (e.g., `/thank-you`)
External domains are blocked by default for security. To allow external redirects, use the `mksddn_fh_allowed_redirect_hosts` filter to whitelist specific domains.

= For Developers =

= Architecture =

**Component-based structure** following SOLID principles with clear separation of concerns:

**Core Components (includes/)**
* `PostTypes` - custom post types registration (`mksddn_fh_forms`, `mksddn_fh_submits`)
* `MetaBoxes` - form settings and submission data management
* `FormsHandler` - main processing logic, REST API, per-form rate limiting, delivery orchestration
* `Shortcodes` - form rendering with AJAX functionality
* `AdminColumns` - admin interface customization
* `ExportHandler` - CSV export with filtering
* `Security` - admin restrictions for submissions (blocks manual create/edit in wp-admin)
* `SpamProtection` - global rate limit, heuristics, Turnstile verification
* `SpamSettingsAdmin` - global spam protection settings page
* `Utilities` - helper functions and form creation utilities
* `GoogleSheetsAdmin` - Google Sheets settings page and OAuth
* `Assets` - asset registration and conditional enqueuing
* `Template Functions` - global functions for PHP template integration

**Traits (includes/traits/)**
* `TelegramFormatterTrait` - HTML escaping and formatting for Telegram messages

**Handlers (handlers/)**
* `TelegramHandler` - Telegram Bot API integration
* `GoogleSheetsHandler` - Google Sheets API integration
* `TemplateParser` - placeholder parsing for Telegram and user reply emails

**Assets (assets/)**
* `css/admin.css` - Admin styles (form settings, export, Google Sheets and spam settings pages)
* `js/admin.js` - Admin scripts (tabs, previews, user reply and trusted origins UI)
* `js/form.js` - Frontend AJAX form submission (enqueued by shortcode or template helpers)
* `js/turnstile-loader.js` - Local loader for Cloudflare Turnstile widget script

= Technology Stack =

* WordPress 5.3+ - core platform
* PHP 8.0+ - server-side logic
* jQuery - client-side form handling
* REST API - form submission API
* Google Sheets API - spreadsheet integration
* Telegram Bot API - notifications

= File Structure =

    mksddn-forms-handler/
    ├── mksddn-forms-handler.php     # Main plugin file
    ├── includes/                     # Core components
    │   ├── class-post-types.php
    │   ├── class-meta-boxes.php
    │   ├── class-forms-handler.php
    │   ├── class-shortcodes.php
    │   ├── class-admin-columns.php
    │   ├── class-export-handler.php
    │   ├── class-security.php
    │   ├── class-utilities.php
    │   ├── class-spam-protection.php
    │   ├── class-spam-settings-admin.php
    │   ├── class-google-sheets-admin.php
    │   ├── class-assets.php
    │   ├── template-functions.php
    │   └── traits/
    │       └── trait-telegram-formatter.php
    ├── handlers/                     # External service handlers
    │   ├── class-telegram-handler.php
    │   ├── class-google-sheets-handler.php
    │   └── class-template-parser.php
    ├── templates/                    # Template files
    │   ├── form-settings-meta-box.php
    │   └── custom-form-examples.php
    ├── assets/                       # Static resources
    │   ├── css/
    │   │   └── admin.css
    │   └── js/
    │       ├── admin.js
    │       ├── form.js
    │       └── turnstile-loader.js
    ├── languages/                    # Translations
    └── uninstall.php                # Cleanup script

= Integration Methods =

**1. Shortcode (Standard)**

    [mksddn_fh_form slug="contact-form"]

Plugin automatically generates HTML form based on configuration.

**2. PHP Templates (Custom Forms)**
Integrate pre-built forms in theme templates:

    <form method="post" action="<?php echo mksddn_fh_get_form_action(); ?>">
        <?php mksddn_fh_form_fields('contact-form'); ?>
        <!-- Your custom fields -->
        <input type="text" name="name" required>
        <input type="email" name="email" required>
        <button type="submit">Send</button>
    </form>

**Available Functions:**
* `mksddn_fh_get_form_action()` - get form action URL
* `mksddn_fh_form_fields($slug)` - output hidden fields (nonce, form_id, honeypot)
* `mksddn_fh_get_form_config($slug)` - get form configuration
* `mksddn_fh_get_rest_endpoint($slug)` - get REST API endpoint for AJAX
* `mksddn_fh_form_has_files($slug)` - check for file fields
* `mksddn_fh_enqueue_form_script()` - enqueue AJAX script
* `mksddn_fh_render_turnstile($slug)` - output Turnstile widget markup (when required)
* `mksddn_fh_enqueue_turnstile()` - enqueue Turnstile loader script
* `mksddn_fh_form_requires_turnstile($slug)` - check if form requires Turnstile

**Accept Any Fields (Advanced):**
For custom forms where you control field names in templates, enable "Accept any fields from frontend" in form settings (Advanced tab) to skip field validation. Stored as post meta `_allow_any_fields` (`0` / `1`). This allows submitting ANY field names without defining them in Fields Configuration. All fields are still sanitized but type validation is skipped.

See `/templates/custom-form-examples.php` for detailed examples.

**User Reply Email (Email Settings tab):**
Optional auto-reply to the user who submitted the form. Configure in the form Email Settings tab:

* `_send_user_reply` — enable/disable auto-reply (`0` / `1`)
* `_user_reply_email_field` — field name from Fields Configuration (`type: email`)
* `_user_reply_type` — `text` (template with placeholders) or `html` (uploaded HTML file)
* `_user_reply_subject` — reply subject with placeholders
* `_user_reply_message` — text template body
* `_user_reply_html_template` — HTML file content stored in post meta

Placeholders: `{form_title}`, `{date}`, `{time}`, `{datetime}`, `{page_url}`, `{field:field_name}`, `{field_label:field_name}`.

HTML template upload: `.html`/`.htm` only, max 100 KB (filter `mksddn_fh_max_html_template_size`). PHP code and script tags in templates are rejected.

User reply can be the only enabled delivery channel — a successful auto-reply counts as a successful form submission. Auto-reply failure alone does not block submission when another channel succeeds; result is reported in `delivery_results.user_reply_email`.

**3. REST API (AJAX)**
Submit forms via REST API without page reload:

    fetch('<?php echo mksddn_fh_get_rest_endpoint("contact-form"); ?>', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(formData)
    });

= Development Standards =

**Coding**
* WordPress Coding Standards compliance
* SOLID principles
* DRY (Don't Repeat Yourself)
* KISS (Keep It Simple)

**Security**
* Input validation for all data
* Output sanitization
* Nonce verification (CSRF protection)
* Capability checks
* Rate limiting (1 request per 10 seconds per IP per form)
* Optional global rate limit across all forms (Forms → Spam Protection)
* Optional spam heuristics and Cloudflare Turnstile (global defaults + per-form inherit / on / off)
* Optional trusted origins check (Origin/Referer) per form — off by default

**Performance**
* Minimal database queries
* Data caching
* Lazy loading of resources
* Conditional script enqueuing

**Compatibility**
* WordPress 5.3+ minimum
* PHP 8.0+ minimum
* Works on WordPress multisite (no network-specific settings UI)
* Frontend forms use semantic HTML and ARIA attributes (aria-label, aria-busy, role="radiogroup"); theme styling and RTL layout depend on the active theme

= WordPress Hooks & Filters =

**Filters:**

`mksddn_fh_allowed_fields` - Modify allowed field names for a form

    add_filter('mksddn_fh_allowed_fields', function($allowed_fields, $form_id, $form_slug) {
        // Allow all fields for specific form
        if ($form_slug === 'my-custom-form') {
            return ['*'];
        }
        // Add specific fields
        return array_merge($allowed_fields, ['custom_field_1', 'custom_field_2']);
    }, 10, 3);

`mksddn_fh_allowed_redirect_hosts` - Whitelist external domains for redirect URLs

    add_filter('mksddn_fh_allowed_redirect_hosts', function($hosts) {
        return array_merge($hosts, ['example.com', 'trusted-partner.com']);
    });

`mksddn_fh_max_html_template_size` - Maximum size in bytes for uploaded user reply HTML templates (default: 102400)

`mksddn_fh_max_template_size` - Maximum Telegram custom template size in characters (default: 10000)

`mksddn_forms_telegram_message` - Modify the Telegram message before sending

    add_filter('mksddn_forms_telegram_message', function($message, $form_data, $form_title, $fields_config) {
        return $message . "\n— Sent via site";
    }, 10, 4);

`mksddn_fh_turnstile_verify_url` - Override the Cloudflare Turnstile siteverify endpoint URL

`mksddn_fh_trusted_origins_bypass` - Skip trusted origins validation for a request (default: false)

    add_filter('mksddn_fh_trusted_origins_bypass', function($bypass, $form_id, $mode) {
        // Allow server-side proxy submissions for a specific form
        if ($form_id === 123 && $mode === 'allowlist') {
            return true;
        }
        return $bypass;
    }, 10, 3);

`mksddn_fh_before_submit` - Block or allow submission after validation, before delivery

    add_filter('mksddn_fh_before_submit', function($allowed, $form_data, $form_config) {
        if (isset($form_data['email']) && str_contains($form_data['email'], 'spam.example')) {
            return new WP_Error('blocked', 'Blocked');
        }
        return $allowed;
    }, 10, 3);

`mksddn_fh_is_spam` - Custom spam decision when built-in heuristics are enabled (default: false)

`mksddn_fh_spam_multi_select_threshold` - Minimum selected options count to treat as spam (default: 7)

`mksddn_fh_client_ip` - Override client IP used for rate limiting and Turnstile (default: `REMOTE_ADDR`). Use this behind Cloudflare/a reverse proxy after you restore the real visitor IP; do not trust `X-Forwarded-For` from the client.

**Actions:**

`mksddn_forms_handler_log_security` - Fired when unauthorized fields are detected (hook for custom logging; no built-in log storage)
`mksddn_forms_handler_log_submission` - Fired when form submission is processed (hook for custom logging)

= REST API =

Namespace: `mksddn-forms-handler/v1`

= List Forms =
* **Method**: GET
* **Path**: `/wp-json/mksddn-forms-handler/v1/forms`
* **Query Parameters**:
  * `per_page` (1–100, default: 10)
  * `page` (>=1, default: 1)
  * `search` (string, optional)
* **Response Headers**: `X-WP-Total`, `X-WP-TotalPages`

= Get Single Form =
* **Method**: GET
* **Path**: `/wp-json/mksddn-forms-handler/v1/forms/{slug}`
* **Response**: Includes `id`, `slug`, `title`, `submit_url`, `fields` (sanitized config), `require_turnstile`, and `turnstile_site_key` when Turnstile is required (never the secret key)

= Submit Form =
* **Method**: POST
* **Path**: `/wp-json/mksddn-forms-handler/v1/forms/{slug}/submit`
* **Content Types**: JSON or multipart/form-data
* **Body (JSON)**: Key/value pairs according to field configuration. The `mksddn_fh_hp` honeypot field may be present and must be empty (spam protection).
* **Body (Multipart)**: Fields and file uploads supported. For multiple files, use `name[]`.

= Validation & Limits =
* Only configured fields accepted; unauthorized fields return `unauthorized_fields` error
* Required fields, email, URL, number (min/max/step), tel (pattern), date, time, datetime-local are validated
* Maximum 50 fields; total payload size ≤ 100 KB
* Rate limiting: 1 request per 10 seconds per IP per form
* Optional global rate limit (all forms combined) — configure under Forms → Spam Protection
* Optional trusted origins check per form (see below); disabled by default (`off`)

= Spam Protection (opt-in) =

Global settings: **Forms → Spam Protection**. Per-form overrides: **Advanced** tab on each form.

**Global rate limit**
* Off by default for backward compatibility
* Limits total submissions per IP across all forms within a time window (default: 20 per hour)
* Works together with the per-form 10-second limit
* Blocked requests return `global_rate_limited` (HTTP 429)

**Spam heuristics**
* Global master switch + per-form mode: inherit / on / off
* Detects common bot patterns: Latin-only name-like strings (15+ chars) with low vowel ratio or long consonant runs; selecting too many options on a multi-select or checkbox group (threshold filterable, default 7)
* Does not flag `array_of_objects`, file fields, or free-text values outside configured name fields
* Blocked requests return `spam_detected` (HTTP 400)

**Cloudflare Turnstile**
* Configure both site key and secret key globally — captcha is not enforced until both are saved
* Global default: **Require Turnstile by default** on the Spam Protection page
* Per-form mode in Advanced settings: inherit / on / off (legacy per-form checkbox values `1`/`0` map to on/inherit)
* Shortcode forms render the widget automatically
* Custom REST/AJAX forms must send `cf-turnstile-response` or `mksddn_fh_turnstile_response` in the request body
* GET form meta includes `require_turnstile` and `turnstile_site_key` when enabled
* Template helpers: `mksddn_fh_render_turnstile()`, `mksddn_fh_enqueue_turnstile()`, `mksddn_fh_form_requires_turnstile()`
* Errors: `turnstile_required`, `turnstile_failed`, `turnstile_not_configured`
* Rate limiting runs before Turnstile verification so failed captcha attempts cannot hammer Cloudflare
* Behind a reverse proxy, restore the visitor IP (or use `mksddn_fh_client_ip`); `REMOTE_ADDR` alone may be the proxy IP

= Trusted Origins (opt-in) =

Additional layer on top of nonce, honeypot, and rate limiting. Configure per form in **Advanced** tab.

**Modes**
* `off` (default) — no origin check; existing forms behave unchanged after plugin update
* `same_site` — accept submissions only from the WordPress site origin (`home_url` / `site_url`)
* `allowlist` — accept only origins listed in the form settings (one per line, e.g. `https://www.example.com`)

**Headers**
* Primary: `Origin`
* Fallback: `Referer` when enabled (default on) for browser form posts without `Origin`

**Errors**
* Blocked requests return `origin_not_allowed` (HTTP 403) in REST and admin-post JSON responses

**Notes**
* Subdomains, `www`, and ports are distinct origins — list each explicitly in allowlist mode
* No database migration: missing meta uses runtime defaults (`off`, referer fallback on)
* Filter `mksddn_fh_trusted_origins_bypass` for infrastructure edge cases

= Examples =

**List forms:**

    curl -s 'https://example.com/wp-json/mksddn-forms-handler/v1/forms'

**Get single form:**

    curl -s 'https://example.com/wp-json/mksddn-forms-handler/v1/forms/contact'

**Submit form (JSON):**

    curl -s -X POST \
      -H 'Content-Type: application/json' \
      -d '{"name":"John","email":"john@example.com","message":"Hi","mksddn_fh_hp":""}' \
      'https://example.com/wp-json/mksddn-forms-handler/v1/forms/contact/submit'

**Submit form with files (multipart):**

    curl -s -X POST \
      -F 'name=John' \
      -F 'email=john@example.com' \
      -F 'attachments[]=@/path/to/file1.pdf' \
      -F 'attachments[]=@/path/to/file2.png' \
      'https://example.com/wp-json/mksddn-forms-handler/v1/forms/contact/submit'

= Supported Field Types =

Fields are configured as JSON in the form settings. Supported types:

* **Basic**: text, email, password
* **Input**: tel, url, number, date, time, datetime-local
* **Text**: textarea
* **Choice**: checkbox, select (supports multiple), radio
* **File**: file uploads (form and REST multipart)
* **Array**: array_of_objects - array of objects with nested field validation

= Field Configuration Notes =

* `name` - field name (required, used as form input name)
* `label` - field label displayed in forms and admin (optional, falls back to `name`)
* `notification_label` - custom label for Telegram/email notifications (optional, priority: notification_label → label → name)
* `type` - field type (required)
* `required` - whether field is required (boolean, default: false)
* `options` can be an array of strings or objects `{ "value": "...", "label": "..." }`
* For `select` with multiple choice, set `multiple: true` (shortcode renders `name[]`)
* For `number`, optional attributes: `min`, `max`, `step`
* For `tel`, optional `pattern` (default server validation uses `^\+?\d{7,15}$`)
* For `date/time/datetime-local`, server validates formats: `YYYY-MM-DD`, `HH:MM`, `YYYY-MM-DDTHH:MM`
* For REST submissions, send arrays for multiple selects
* Pattern validation: use standard regex syntax (backslashes are preserved, invalid patterns are rejected)

= File Field Options =

* `allowed_extensions`: Array of extensions, e.g. `["pdf","png","jpg"]`
* `max_size_mb`: Maximum size per file (default: 10)
* `max_files`: Maximum files per field (default: 5)
* `multiple`: Allow multiple files

= Example JSON Configuration =

    [
      {"name":"name","label":"Name","type":"text","required":true,"placeholder":"Your name"},
      {"name":"email","label":"Email","notification_label":"Email Address","type":"email","required":true},
      {"name":"phone","label":"Phone","type":"tel","pattern":"^\\\\+?\\\\d{7,15}$"},
      {"name":"website","label":"Website","type":"url"},
      {"name":"age","label":"Age","type":"number","min":1,"max":120,"step":1},
      {"name":"birth","label":"Birth date","type":"date"},
      {"name":"message","label":"Message","type":"textarea","required":true},
      {"name":"agree","label":"I agree to Terms","type":"checkbox","required":true},
      {
        "name":"services",
        "label":"Choose services",
        "type":"select",
        "multiple":true,
        "options":["seo","smm","ads"]
      },
      {
        "name":"attachments",
        "label":"Attach files",
        "type":"file",
        "multiple":true,
        "allowed_extensions":["pdf","png","jpg"],
        "max_size_mb":10,
        "max_files":3
      },
      {
        "name":"products",
        "label":"Products",
        "type":"array_of_objects",
        "required":true,
        "fields":[
          {"name":"name","label":"Product Name","type":"text","required":true},
          {"name":"size","label":"Size","type":"text","required":true},
          {"name":"color","label":"Color","type":"text","required":true},
          {"name":"quantity","label":"Quantity","type":"number","required":true,"min":1},
          {"name":"price","label":"Price","type":"number","required":true,"min":0}
        ]
      }
    ]

= Pattern Validation Examples =

Common regex patterns for validation (use in JSON with double backslashes):

* Phone (international): `"pattern": "^\\+?\\d{7,15}$"`
* Phone (US): `"pattern": "^\\(\\d{3}\\)\\s?\\d{3}-\\d{4}$"`
* Postal code (US): `"pattern": "^\\d{5}(-\\d{4})?$"`
* Postal code (RU): `"pattern": "^\\d{6}$"`
* Only letters: `"pattern": "^[a-zA-Z]+$"`
* Alphanumeric: `"pattern": "^[a-zA-Z0-9]+$"`
* URL slug: `"pattern": "^[a-z0-9-]+$"`

**Important notes:**
* In JSON, backslashes must be doubled (e.g., `\\d` instead of `\d`, `\\+` instead of `\+`)
* HTML tags in patterns will be automatically removed for security
* Invalid regex patterns will be rejected silently (check debug.log if WP_DEBUG is enabled)

= Array of Objects Field Type =

The `array_of_objects` type allows you to define arrays with nested field validation. Each item in the array is validated according to the nested `fields` configuration.

**Configuration:**
* `name`: Field name (required)
* `label`: Field label (required)
* `notification_label`: Custom label for notifications (optional, priority: notification_label → label → name)
* `type`: Must be `"array_of_objects"` (required)
* `required`: Whether the array is required (default: false)
* `fields`: Array of field configurations for each object in the array (required)

**Nested fields support all standard field types** (text, email, tel, url, number, textarea, etc.) with full validation. Nested fields also support `notification_label` for custom labels in Telegram/email notifications.

**Example REST API submission:**

    {
      "email": "user@example.com",
      "phone": "+1234567890",
      "products": [
        {
          "name": "T-Shirt",
          "size": "M",
          "color": "Red",
          "quantity": 2,
          "price": 1500
        },
        {
          "name": "Jeans",
          "size": "L",
          "color": "Blue",
          "quantity": 1,
          "price": 3000
        }
      ]
    }

= External Services =

This plugin can connect to external services when explicitly enabled in a form's settings:

= Google OAuth2 and Google Sheets API =
* **Purpose**: Authenticate and append rows to a spreadsheet
* **When**: Only if "Send to Google Sheets" is enabled for a form and valid credentials are provided
* **Data sent**: Form fields configured for the form, form title, timestamp
* **Endpoints used**: `https://oauth2.googleapis.com/token`, `https://sheets.googleapis.com/v4/spreadsheets/...`
* **Terms**: https://policies.google.com/terms
* **Privacy**: https://policies.google.com/privacy

= Telegram Bot API =
* **Purpose**: Send a message with submission content to specified chat(s)
* **When**: Only if "Send to Telegram" is enabled for a form and bot token + chat IDs are configured
* **Data sent**: Form fields configured for the form, form title
* **Endpoint used**: `https://api.telegram.org/bot<token>/sendMessage`
* **Terms/Privacy**: https://telegram.org/privacy

= Privacy Notes =
* No IP address or user agent is transmitted to external services; only form field values are sent
* External delivery is opt-in per form and disabled by default

== Upgrade Notice ==

= 2.8.0 =
Enable Use Custom Template in a form’s email settings to customize notifications sent to form recipients. Existing forms use the standard table by default.

= 2.7.0 =
New feature: Spam Protection — optional global rate limit, bot heuristics, and Cloudflare Turnstile. All opt-in by default; enable under Forms → Spam Protection and per-form Advanced settings. Recommended update if your forms receive bot spam.

= 2.6.0 =
New feature: Trusted origins — optional per-form Origin/Referer protection in Advanced settings. Opt-in only; default is off, so existing forms keep working unchanged.

= 2.5.2 =
Bug fix: Google Sheets form submissions and tab name handling. Form title is now written to the sheet. Recommended update if you use Google Sheets integration.

= 2.5.1 =
Bug fix: Google Sheets OAuth "Connect to Google" used an incorrect redirect URI after the settings page move in 2.5.0. Recommended update if you use Google Sheets integration.

= 2.5.0 =
New feature: User reply email — optional auto-reply to the submitter with text template or uploaded HTML file. Recommended update.

= 2.4.1 =
Improvement: Loading state and accessibility for the AJAX submit button (spinner, aria-busy, label restored after response). Optional update.

= 2.4.0 =
New feature: Redirect URL after form submission and custom Telegram templates with placeholders. Email notification settings migration. Enhanced error logging and localization. Recommended update.

= 2.3.0 =
Improvement: Localization for error messages and Telegram/email/Google Sheets UI. Telegram and email notifications use field labels from form config. Regex pattern validation fix. Attachment metadata generated only for images (faster uploads). Recommended update.

= 2.2.0 =
New feature: Tabbed interface for form settings with better organization. Improved localization for Google Sheets settings page. Admin structure improvements for better usability. Recommended update.

= 2.1.1 =
Improvement: Enhanced form accessibility with aria-label attributes for required fields without labels. Improved label management and form field handling. Recommended update for better accessibility compliance.

= 2.1.0 =
Improvement: Page URL field moved from submission info to submission data section. Page URL is now included in all notifications (email, Telegram, Google Sheets). Recommended update for better notification tracking.

= 2.0.0 =
Major update: Russian language support, form customization (custom submit button text, HTML after button, custom success messages), improved AJAX file uploads, enhanced security. Recommended update.

= 1.3.1 =
Compatibility update: Tested with WordPress 6.9. Recommended update for users upgrading to WordPress 6.9.

= 1.3.0 =
New `array_of_objects` field type with nested validation. Security: Arrays restricted to `array_of_objects` only. Update forms using `text` for arrays. Recommended for better security.

= 1.2.0 =
New feature: Support for nested arrays and objects in form submissions (e.g., product arrays). Improved display of complex data structures in admin, email, and Telegram. Recommended update for e-commerce and complex form integrations.

= 1.1.1 =
Security update: Fixed URL escaping in template examples. Recommended update for WordPress Coding Standards compliance.

= 1.1.0 =
New feature: Template functions for custom forms integration. Bug fix: Improved Telegram message formatting. Fully backward compatible.

== Changelog ==

= 2.8.0 =
* Feature: Custom email notification templates per form with field placeholders and line breaks
* Feature: Generate a starter template from the form fields and preserve edits when the template is disabled
* Fix: Preserve line breaks in submitted textarea values during sanitization

= 2.7.0 =
* Feature: Spam Protection settings page (Forms → Spam Protection) — global rate limit, heuristics master switch, Turnstile keys
* Feature: Per-form Advanced options — Require Turnstile, spam heuristics (inherit / on / off)
* Feature: Cloudflare Turnstile verification for REST and admin-post submissions
* Feature: Built-in spam heuristics (gibberish Latin name detection, excessive multi-select)
* Feature: Global rate limit across all forms per IP (default off)
* Filter: `mksddn_fh_before_submit` — block submission before delivery channels run
* Filter: `mksddn_fh_is_spam` — custom spam rules when heuristics are enabled
* Filter: `mksddn_fh_spam_multi_select_threshold` — adjust multi-select spam threshold
* Helpers: `mksddn_fh_render_turnstile()`, `mksddn_fh_enqueue_turnstile()`, `mksddn_fh_form_requires_turnstile()`
* Improved: Internal fields (honeypot, Turnstile token) stripped before field validation
* Compatibility: All spam features are opt-in; existing forms behave unchanged after update

= 2.6.0 =
* Feature: Trusted origins — optional per-form Origin/Referer allowlist (`off` | `same_site` | `allowlist`) in Advanced settings
* Feature: Referer fallback toggle for browser compatibility when Origin header is absent
* Security: Submissions blocked with `origin_not_allowed` before file processing and delivery integrations
* Security: Origin/Referer headers sanitized with `sanitize_url` (WordPress convention)
* Filter: `mksddn_fh_trusted_origins_bypass` for edge-case infrastructure bypass
* Improved: Trusted origins settings cached in form config to avoid extra meta queries
* Improved: Rate limit is not consumed when a request is blocked by origin validation
* Improved: Admin error notice when allowlist mode is saved without valid origins
* Improved: Invalid `trusted_origins_mode` values are treated as `off` (logged, request allowed)
* Compatibility: Default mode is `off`; explicit runtime defaults; no migration required for existing forms

= 2.5.2 =
* Fixed: Google Sheets submissions failed on PHP 8+ because form title was not passed to the API handler
* Fixed: Sheet tab targeting — empty tab name appends to the first tab; named tabs use correct A1 notation and URL encoding
* Improved: Form title is included as the second column in Google Sheets rows
* Improved: Google Sheets tab name field label and help text

= 2.5.1 =
* Fixed: Google Sheets OAuth redirect URI mismatch — "Connect to Google" now uses the same redirect URI as the token exchange and setup instructions
* Improved: Single source of truth for OAuth redirect URI via `GoogleSheetsHandler::get_oauth_redirect_uri()`
* Fixed: Admin assets enqueue on the Google Sheets settings submenu page

= 2.5.0 =
* Feature: User reply email — optional auto-reply to the submitter in Email Settings (text template with placeholders or uploaded HTML file)
* Feature: `TemplateParser::parse_for_email()` for HTML-safe placeholder replacement in user reply emails
* Filter: `mksddn_fh_max_html_template_size` for HTML template upload size limit

= 2.4.1 =
* Improved: Submit button shows a loading spinner during AJAX submission; original button markup is restored on complete (custom labels/HTML preserved)
* Improved: Accessibility — disabled state, aria-busy, and aria-label on the submit button while the request is in progress

= 2.4.0 =
* Feature: Redirect URL after form submission - configure absolute URLs (same domain) or relative paths; external domains require whitelist filter
* Feature: Custom Telegram templates with placeholders for form fields, system data (date, time, page URL), and field labels; supports HTML formatting
* Improved: Email notification settings migration for existing forms
* Improved: Enhanced error logging and input sanitization
* Improved: Localization support for admin confirmation and error messages
* Technical: TemplateParser class and TelegramFormatterTrait for template handling

= 2.3.0 =
* Improved: Localization — error messages (spam, rate limit, invalid data), notification labels (Telegram/email), default email subject, and Google Sheets connection messages are now translatable
* Improved: Telegram and email notifications use field labels from form configuration (notification_label → label → name), including nested fields in array_of_objects; Google Sheets continues to receive values only (no label mapping)
* Improved: Regex pattern validation on form config save — preserves backslashes, validates syntax; invalid patterns rejected with debug log
* Improved: Fields config JSON stored with wp_slash to prevent backslash stripping; pattern note added in Fields Configuration UI
* Improved: Attachment metadata (thumbnails, etc.) generated only for image MIME types — faster handling of large non-image uploads
* Technical: TelegramHandler and FormsHandler::build_email_body() accept optional fields_config for label mapping; Utilities::sanitize_pattern_for_storage() for pattern sanitization

= 2.2.0 =
* Feature: Tabbed interface for form settings - improved organization with separate tabs for Form Fields, Email Settings, Telegram, Google Sheets, Admin Storage, Display, and Advanced options
* Improved: Google Sheets settings page moved to a submenu under Forms section for better admin structure
* Improved: Enhanced localization support for Google Sheets settings page with Russian and English translations
* Technical: Updated redirect URIs to point to the correct admin page with improved consistency
* Technical: Added tab navigation functionality with JavaScript for seamless settings management

= 2.1.1 =
* Improved: Enhanced form accessibility with aria-label attributes for required fields without labels
* Improved: Better label management - removed unnecessary label display for fields without labels
* Improved: Enhanced form examples for consistency in required field handling
* Technical: Refactored form field handling to improve accessibility compliance

= 2.1.0 =
* Improved: Page URL field moved from "Submission Info" meta box to "Submission Data" section
* Improved: Page URL is now included in all notifications (email, Telegram, Google Sheets)
* Technical: Added `get_page_url()` method to extract page URL from referer
* Improved: Page URL automatically displayed as clickable link in submission data

= 2.0.0 =
* Feature: Added Russian language support with complete translation files (.po and .mo)
* Feature: Form customization - custom submit button text, HTML after button, and custom success messages
* Feature: Improved file upload handling via AJAX with FormData support
* Security: Added direct access checks in multiple classes for better security
* Improved: Enhanced error handling with JSON responses for nonce verification failures
* Improved: Updated documentation for shortcode usage and asset registration

= 1.3.1 =
* Compatibility: Tested with WordPress 6.9

= 1.3.0 =
* Feature: New `array_of_objects` field type with full nested field validation
* Feature: Type-specific validation for nested fields (email, number, tel, url, etc.)
* Feature: Type-specific sanitization for nested fields in arrays
* Security: Arrays are now restricted to `array_of_objects` type only - prevents validation bypass
* Security: Simple field types (text, email, number, etc.) now reject arrays for better security
* Improved: Each array item is validated according to nested field configuration
* Improved: Better error messages for array validation with item index
* Technical: Added `validate_array_of_objects()` method for comprehensive array validation
* Technical: Added `sanitize_array_of_objects()` method for type-based sanitization
* Technical: Updated field configuration sanitization to support nested `fields` property
* Breaking: Forms using `text` type for arrays must be updated to `array_of_objects` type
* Full backward compatibility for existing form submissions (data format unchanged)

= 1.2.0 =
* Feature: Added support for nested arrays and objects in REST API submissions
* Feature: Recursive sanitization for complex data structures (arrays of objects)
* Improved: Array of objects now displays as formatted tables in email notifications
* Improved: Array of objects formatted in Telegram messages with proper structure
* Improved: Array of objects saved as JSON in Google Sheets for better data handling
* Improved: Admin submission detail view now shows arrays of objects as HTML tables
* Improved: Admin submissions list shows item count for arrays of objects instead of "Array"
* Improved: Better handling of nested data structures in all delivery methods
* Technical: Added recursive value sanitization method (sanitize_value_recursive)
* Technical: Added recursive data size calculation for nested structures
* Technical: Added helper methods for detecting and rendering arrays of objects
* Full backward compatibility - all existing forms continue to work

= 1.1.1 =
* Security: Added esc_url() escaping for all URL outputs in custom-form-examples.php template
* Fixed: WordPress Coding Standards compliance for template output functions

= 1.1.0 =
* Added support for custom forms in PHP templates
* New template functions for easy integration: mksddn_fh_get_form_action(), mksddn_fh_form_fields(), mksddn_fh_get_form_config()
* New helper functions: mksddn_fh_get_rest_endpoint(), mksddn_fh_form_has_files(), mksddn_fh_enqueue_form_script()
* Added "Accept any fields from frontend" option - skip field validation for custom forms (Advanced Settings)
* New filter: mksddn_fh_allowed_fields - dynamically control allowed field names (supports wildcard '*')
* Added comprehensive examples in templates/custom-form-examples.php
* Extended Utilities class with methods for template integration
* Fixed: Telegram message formatting switched from Markdown to HTML to prevent parsing errors
* Improved: Better handling of special characters in Cyrillic text (dashes, dots, brackets)
* Added: escape_html_for_telegram() method for proper HTML escaping
* Full backward compatibility - all existing shortcodes continue to work

= 1.0.5 =
* REST: Fixed warnings caused by implicit array-to-string conversions (multipart submissions)
* Validation: Hardened guards for email/url/tel/number; refined date/time/datetime-local handling
* REST: Correct total payload size calculation for array values

= 1.0.4 =
* Fields: Added select (with multiple) and radio support in shortcode
* Config: `options` and `multiple` support in fields JSON
* Validation: Ensured submitted values match configured options
* Emails/Admin: Proper rendering of array values (comma-separated)
* Docs: README and readme.txt updated with field types and examples

= 1.0.3 =
* REST: Removed legacy `/wp/v2/forms` route; unified custom namespace
* REST: Added GET endpoints in custom namespace:
  - `GET /wp-json/mksddn-forms-handler/v1/forms`
  - `GET /wp-json/mksddn-forms-handler/v1/forms/{slug}`
* Docs: Updated README and user guides (FAQ, Integrations)
* Meta: Bumped plugin version to 1.0.3

= 1.0.2 =
* Enqueued scripts/styles properly, removed inline JS/CSS
* Prefixed options/transients and custom post types
* REST: custom namespace only; added honeypot and rate limiting
* Security: strict sanitization/validation for fields config JSON
* Compliance updates per Plugin Review feedback
* Prefixes, REST adjustments, enqueue fixes, security hardening
* Readme External services section added

= 1.0.1 =
* Added `uninstall.php` to clean plugin options and transients (keeps CPT data)
* Version metadata adjusted

= 1.0.0 =
* Initial release
* Multiple delivery methods (email, Telegram, Google Sheets)
* REST API support
* Custom post types for forms and submissions
* Security measures and validation
* Clean, maintainable code structure
