# Journal import: clean-up report

- Posts: 210 (published and scheduled), about 242,144 words
- Images carried with them: 241 (featured images and images inside posts)
- alt added: 29
- attachment alt set: 93
- attachment phone text removed: 2
- attrs removed: 3,271
- chat tracking removed: 24
- featured images replaced: 3
- h1 to h2: 16
- heading bold removed: 1,731
- inline image without attachment: 9
- links made relative: 498
- links pointed to new pages: 245
- phone links fixed: 3
- phone numbers set: 86
- spans removed: 5,652
- wrappers removed: 333
- Meta descriptions filled from the post's first sentences: 13

  - `top-5-architectural-styles-for-custom-homes`: Designing a custom home starts with inspiration—and nothing sets the tone like your architectural style.
  - `designing-a-home-that-fits-your-lifestyle-key-considerations`: When it comes to building a custom home, design isn’t just about how it looks—it’s about how it works for your life.
  - `smart-home-features-worth-including-from-the-start`: When building a custom home, you’re not just planning for today—you’re preparing for how you’ll live in the years to come.
  - `kitchen-bath-remodels-natural-light-functionality-luxury-finishes`: Kitchens and bathrooms are more than just functional rooms—they set the tone for the entire home.
  - `building-a-custom-home-office-or-studio-that-inspires-productivity`: The home office has evolved from a simple spare-room setup to one of the most important spaces in a modern home.
  - `trending-materials-finishes-in-luxury-kitchens-of-2025`: The kitchen has always been the heart of the home—but in 2025, it’s also a statement of personal style and modern innovation.
  - `the-most-influential-home-design-trends-shaping-2026`: Home design is evolving faster than ever, shaped by new technologies, wellness-focused living, and shifting lifestyle priorities.
  - `the-art-of-layered-lighting-in-modern-home-remodeling`: Lighting is one of the most transformative elements in any home remodel.
  - `maximizing-natural-light-design-tips-for-brighter-interiors`: Natural light plays a crucial role in home design, impacting everything from aesthetics to mood and energy efficiency.
  - `choosing-the-perfect-location-for-your-custom-dream-home`: Building a custom dream house is an exciting endeavor that begins with determining the ideal location.
  - `the-real-benefits-of-building-on-your-own-lot-and-why-they-matter-more-than-most-people-realize`: The Real Benefits of Building on Your Own Lot and Why They Matter More Than Most People Realize There's a point many homebuyers reach when the search for…
  - `how-to-vet-build-on-your-own-lot-builders-the-right-questions-lead-to-the-right-builder`: The Right Questions Lead to the Right Builder Not every custom builder is set up to work with land you bring to the table.
  - `we-build-on-your-lot-in-lake-norman-what-that-promise-actually-looks-like-in-practice`: What That Promise Actually Looks Like in Practice "We build on your lot" is a phrase a lot of builders use, but what it actually delivers depends entirely…

## Search and AI additions (plugin 0.6.8, theme 0.6.17)
- **Every article:**
  - "In short" summary at the top, taken from the article's own meta description;
  - a table of contents with jump links when there are 4 or more sections;
  - a "Related service" link based on the article's category;
  - an "About Next Horizon Homes" box (veteran-owned, 22+ years, NC GC License #82063, team-led with Matt involved);
  - three related articles;
  - breadcrumbs with structured data, and a "Next Horizon Homes" byline.
- **FAQ data:** FAQPage structured data built from the article's own FAQ section, when it has at least 2 questions.
- **/llms.txt:** a plain-text guide to the site for AI tools. It covers services, towns, communities and the latest 60 articles.
- **Old addresses:** the current site's addresses that the new site replaces get a 301 redirect, but only when the address would otherwise show "page not found":
  - about 60 old service and landing pages
  - 31 old plan pages
  - links that were already broken, such as /schedule
- **Links inside posts:** they point straight at the new pages, so no link in a post goes through a redirect or ends on "page not found".
- **Phone number:** every phone number and phone link in the posts is now (704) 966-0510.
- **Featured images:** the three ChatGPT-made images are replaced with NHH photos:
  - Whitewash Trail front
  - Whitewash Trail aerial
  - Wateredge Drive lakefront

## How to import (staging)
1. Upload plugin nhh-core 0.6.8, then theme 0.6.17, using "Replace current with uploaded" for each. Then load any page. This:
   - creates the Journal and Land pages and the land form;
   - trashes the "Hello world!" post and the "Sample Page".
2. Go to Tools → Import → WordPress. Install the importer if asked, then run it.
3. Choose `source\xml\nhh-journal-import.xml`.
4. Assign the posts to Matt's user and tick "Download and import file attachments".
   The images download from nexthorizonhomes.com, so keep the live site up. If the import stops partway, run it again; posts already in are skipped.
5. Purge the Rocket cache.

## Still open
- **Missing images.** 9 inline images point to files that are not in the media library export. They keep loading from the live site until launch.
- **Old SEO pages.** About 20 of them are now redirected, not rebuilt, for example:
  - /ground-up-construction/
  - /top-custom-home-builders/
  - /build-on-your-own-land/

  If any of them brings in real search traffic, it can be rebuilt as its own page.
