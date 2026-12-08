# Hostinger Reach Newsletter Setup

The site's newsletter forms post to `/subscribe.php` ([public/subscribe.php](../public/subscribe.php)), which submits subscribers server-side to the **Hostinger Reach public API** (`POST https://developers.hostinger.com/api/reach/v1/profiles/{profileUuid}/contacts`).

Your Reach API key is **never** stored in Git or inside `public_html`.

## One-Time Setup on Hostinger (2 Minutes)

1. Open **Hostinger hPanel → Files → File Manager** for `aitoolsoptimizer.com`.
2. Navigate **one folder above** `public_html` (i.e., `/domains/aitoolsoptimizer.com/` — the parent directory containing `public_html`, NOT inside `public_html`).
3. Create a new file named `reach-config.php` with the following contents:

```php
<?php
return [
  // Paste your Hostinger API token (from hPanel -> API -> API tokens)
  'api_token' => 'YOUR_HOSTINGER_API_TOKEN_HERE',

  // Optional: pin a specific Reach profile UUID (if omitted, subscribe.php
  // automatically resolves your aitoolsoptimizer Reach profile and caches it).
  'profile_uuid' => '',

  // Optional: existing Reach tag UUIDs to attach to every new subscriber
  'tag_uuids' => [],
];
```

4. Set file permissions on `reach-config.php` to `600` (owner read/write only).
5. Test by submitting your own email on `https://aitoolsoptimizer.com/` — you should see `"You're in!"` and the contact will appear under **Hostinger Reach → Audience → Contacts** with `Note: Source: homepage`.

## Notes
- Because `reach-config.php` lives outside `public_html`, Git deployments that overwrite `public_html` will never delete or overwrite your API token, and visitors can never download it over HTTP.
- If you enable **Double opt-in** in Hostinger Reach settings, new contacts automatically receive Reach's confirmation email.
- Pair new contacts with a Reach Welcome Automation to send your first welcome email automatically.
