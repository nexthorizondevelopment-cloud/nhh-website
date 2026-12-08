# Journal import: clean-up report

- Posts: 210 (published and scheduled), about 242,058 words
- Images carried with them: 242 (featured images and images inside posts)
- alt added: 29
- attrs removed: 3,271
- chat tracking removed: 24
- h1 to h2: 16
- heading bold removed: 1,731
- inline image without attachment: 9
- links made relative: 498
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

## How to import (staging)
1. Upload theme 0.6.13 and plugin nhh-core 0.6.6. This creates:
   - the Journal page at /blog/, set as the posts page
   - the Land Acquisition & Development page
   - the land form
   It also trashes WordPress's "Hello world!" sample post.
2. Go to Tools → Import → WordPress. Install the importer if asked, then run it.
3. Choose `nhh-journal-import.xml`.
4. Assign the posts to Matt's user and tick "Download and import file attachments".
   The images download from nexthorizonhomes.com, so the live site must stay up during the import.
5. If the import stops partway (a hosting time limit), run it again. Posts that are already
   in are skipped.

## Left for Matt to decide (not changed)
- **Phone numbers.** Some posts give a number other than (704) 966-0510:
  - 704-389-5324 (37 times)
  - 704-677-6970 (2)
  - 704-966-7838 (2)
  - 704-318-2484 (1)
- **AI-made featured images.** Three posts use featured images whose file names show they
  were made in ChatGPT:
  - what-to-look-for-in-build-on-your-lot-custom-home-builders
  - building-on-your-own-land-in-lake-norman
  - phase-by-phase-ground-up-construction-in-lake-norman
- **Missing images.** 9 inline images point to files that are not in the media library
  export. They keep loading from the live site until launch.
- **A page and a post share an address.** On the current site, a page and a post both use
  /built-custom-homes-in-lake-norman-nc/. If both exist on the new site, the page wins.
