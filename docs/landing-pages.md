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

## 0.6.29 core / 0.6.33 theme: form in the hero, county guides, "Lake Norman to Lake Hickory"

- **Region wording:** headlines, eyebrows, page titles, Yoast titles/descriptions and the proof strip now say
  "Lake Norman to Lake Hickory". Draft pages get the new title and Yoast meta automatically (only while still drafts).
  Lines about a specific home on Lake Norman were left as they are, because they are facts about that home.
- **Inquiry form above the fold:** the form now sits in the hero, beside the headline on desktop, right after the
  headline on phones (the lead text, call button and guide link are hidden there; the sticky bar has the call).
  The old form section at the bottom is now "After you reach out" with buttons back up to the form.
- **County guides:** four PDFs (Lincoln, Catawba, Iredell, Mecklenburg) in the theme at
  `assets/guides/{county}-county-building-guide.pdf`, built by `tools/guides/build.py` + `render.js`
  (nhh-report-layout page system). No email address in them. Sources and the as-of date (December 2026) are on the last page.
  Review the guides each year or when an office moves or a rule changes.
- **Guide form** ("Guide: County building guide", option `nhh_gf_guide`): name, email, county, privacy.
  The thank-you shows the download link; the visitor is emailed the link; Matt is notified; the person goes to
  JobTread as a New Lead customer labeled "Website guide download: {County} County building guide"
  (no job is created, since there is no project address). `[nhh_guide_form kind="custom|renovation"]`.
- **GA4:** new event `guide_download` (with `county`). Mark it as a key event if you want to count downloads,
  separately from `generate_lead`.

### Waiting on Matt
- Read the four guides for accuracy and tone before the pages go live.
- Phone numbers for Iredell offices are not in the guide (no official source found); add them if you have them.
- The visitor email is sent from the site's default "from" address through your SMTP plugin: send a test download.

## 0.6.36 theme: guide offer up top, refined look

- The free county guide is now the offer above the fold: headline on the left, a white card on the right with the
  guide covers, three "what's inside" points and the short guide form (name, email, county). On phones the card
  follows the headline. The hero also links to the inquiry form ("Ready to talk?") and the phone number.
- The full inquiry form moved to the end of the page ("Start the conversation"), beside "What happens next".
  All "Discuss…" buttons and the sticky bar on phones still jump to it.
- Quieter, higher-end palette on these two pages: no warm-gray (pink-looking) backgrounds, a dark band for the
  mid-page call to action, white form cards, more space and finer type on the eyebrows and trust strip.

## core 0.6.33 / theme 0.6.38: guide offer on every location page; Lake Hickory guide

- New fifth guide: **Lake Hickory** (`assets/guides/lake-hickory-building-guide.pdf`), covering the four lakeside
  counties (Catawba, Alexander, Caldwell, Burke), the City of Hickory and the lakeside towns. Cover photo: Whitewash
  Trail (Sherrills Ford), captioned as such; no finished Lake Hickory photo exists yet.
- Every location page now has a "Free ... building guide" section (anchor `#guide`) with that county's guide cover
  and the guide form, preset to the right guide: Lincoln (Denver, Lincolnton, Iron Station), Catawba (Sherrills Ford,
  Maiden, Newton, Conover, Hickory), Iredell (Mooresville, Troutman, Statesville), Mecklenburg (Cornelius,
  Huntersville, Davidson) and Lake Hickory. Mapping: `GUIDE_FOR` in tools/pages/blocks.py.
- The guide form's county field is now "Which guide?" and includes Lake Hickory; `[nhh_guide_form county="..."]`
  preselects it. The form enqueues landing.js wherever it appears, so campaign fields and `guide_download` work on
  the location pages too.

## core 0.6.34 / theme 0.6.39: the guide moved to the top of every location page

- The guide card now sits beside the page header (right column on desktop; right after the headline on phones,
  before the intro), so it is above the fold. The separate guide section lower on the page is gone; each page
  has one guide form. Helper: `hero_with_guide()` in tools/pages/blocks.py.
- "Which guide?" is hidden when the page has already chosen the guide (it still submits the page's guide).
- Gravity Forms buttons in the landing and guide forms now use the brand blue and the site's button style.
