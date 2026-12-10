# Google reviews on the website

Status: theme 0.6.50 and nhh-core 0.6.43 are live (Dec 10, 2026); 0.6.44 adds the landing-page fix. Not live until Matt installs Trustindex and the new theme and plugin versions.

## What it does

- `[nhh_google_reviews]` (nhh-core `includes/reviews.php`) prints a "What our clients say" band:
  - a note that the reviews shown are a selection of 5-star Google reviews;
  - the Trustindex widget;
  - a "See all our reviews on Google" link.
- **Where it appears:**
  - automatically, just before the "Where we build" strip: home, all town pages, all neighborhood pages and the Neighborhoods hub;
  - on both luxury landing pages, just above the inquiry form. The live pages hold saved copies of their content, so nhh-core 0.6.44 attaches the band to the inquiry group (anchor "inquiry") in code.
- **Without the plugin:** with Trustindex not installed or not connected, the band prints nothing. The pages look exactly as they do today.
- Printed at most once per page.

## Compliance

The FTC consumer review rule (16 CFR 465.7, in effect since Oct 21, 2024) bars presenting the displayed reviews as all or most of the reviews when lower ratings are filtered out. Showing only 5-star reviews is fine as long as the page:
- says it is a selection;
- shows the overall Google rating and review count (choose a Trustindex layout with a rating header);
- links to the full Google profile.

Never edit review text. Never invent reviews.

## Live setup (Matt)

1. Plugins → Add New: search "Widgets for Google Reviews" by Trustindex, then install and activate.
2. In the Trustindex menu, connect the Google Business Profile.
3. Choose a layout with a header showing the rating and review count. Filter to 5-star reviews only. Show reviewer names as first name and last initial.
4. Install nhh-theme 0.6.50 and nhh-core 0.6.43.
5. Check the home page, a town page and the custom homes landing page.

## To confirm

- That https://maps.app.goo.gl/HfJdT8SHhKPRJnP77 (taken from NHH's journal posts) is the right Google Business Profile. Change it with the `nhh_google_reviews_url` option.
- Whether the free plugin picks up new reviews automatically or needs a manual sync. Check the Trustindex screen after setup.
- Privacy policy: add a line once Trustindex is live. Draft: "Some pages show our Google reviews through a widget provided by Trustindex. When those pages load, your browser may connect to Trustindex's servers, and Trustindex's own privacy policy applies to that connection."

## Local testing

- I couldn't download the plugin into the local test site (WordPress.org is blocked there).
- A local-only stand-in shortcode (mu-plugins/zz-local-reviews-mock.php, not in the repo) was used to check placement, once-per-page printing, and desktop and phone layout.
- With the stand-in removed, no band prints.
