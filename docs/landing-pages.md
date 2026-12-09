# Luxury landing pages (theme 0.6.32, core 0.6.28)

Two pages for visitors from Google, ads and referrals. Both are created once as **drafts**;
Matt reviews and publishes them.

| Page | Address | Pattern | Form |
|---|---|---|---|
| Luxury Custom Homes in Lake Norman | `/luxury-custom-homes/` | `nhh/landing-custom-homes` | "Landing: Luxury Custom Homes in Lake Norman" |
| Luxury Home Renovations in Lake Norman | `/luxury-home-renovations/` | `nhh/landing-renovations` | "Landing: Luxury Home Renovations in Lake Norman" |

- Template **Landing page (logo and phone only)**: `templates/page-landing.html`, parts `header-landing` and `footer-landing`.
- Copy and layout: `tools/pages/landing.py` (run it to rebuild both patterns).
- Forms, lead hand-off, drafts, script: `nhh-core/includes/landing.php`, `nhh-core/assets/landing.js`.
- Yoast titles: "Luxury Custom Homes in Lake Norman, NC | Next Horizon Homes" and "Luxury Home Renovations in Lake Norman | Next Horizon Homes".

## Forms

Custom home: name, email, "How should we reach you?" (Email is fine / Please call me → phone required and texting consent shown), land status (own a lot / under contract / still looking; values match the JobTread lot field), address or town (only when they own or are under contract; optional), plans (not yet / architect or designer / have plans), timeline, optional description, privacy consent.

Renovation: name, email, reach preference (+ phone), where the home is (required), what to change (checkboxes: whole house, major addition, layout of several rooms, kitchen, primary suite, outdoor living connection, basement, something else), optional details, timeline, privacy consent.

Both: hidden page title and URL, utm_source/medium/campaign/term/content, gclid, fbclid (filled by landing.js from the address and kept for the visit). No budget question and no uploads.

Each submission is emailed (matt@, mail@), saved in Gravity Forms and sent to JobTread as a New Lead with the note
"Website inquiry: Luxury custom home (landing page)" or "... Luxury renovation (landing page)", callback yes/no, plans or changes, campaign values, page and URL.

Thank-you message: "Thank you, {first}. We received your inquiry. We will reach out to talk through your project. If you would rather talk now, call (704) 966-0510." (No response time.)

## Analytics (GA4 through Site Kit)

- `generate_lead` once per successful submission, with `form` and `landing_page` (custom or renovation).
- `phone_call_click` on every tap of a phone link, with `landing_page` and `link_location` (header, sticky_bar, page).
- To count them as conversions, mark both as key events in GA4 (Admin → Events). Register `landing_page` as a custom dimension to split them by page.

## Waiting on Matt

- Pricing, minimum project size, budget ranges and a budget question: none published.
- Response time: none promised.
- Client reviews: none on the pages; no verified reviews supplied.
- Before-and-after photos: none on file for these projects.
- What each renovation client wanted to change: not on file; captions describe only what we built.
- Missing photos: see the review list sent on 2026-12-09.
