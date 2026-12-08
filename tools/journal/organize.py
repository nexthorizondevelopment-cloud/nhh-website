"""Journal organization (2026-12-08, approved by Matt):
- 12 near-exact copies: keep the stronger copy, redirect the other;
- 7 overlapping pairs: merge into one article (the longer one, plus any section the other
  covers that it does not), redirect the other;
- 6 topics replace the 15 old categories and 159 tags.
"""
import re

# (keep-candidate A, B) pairs found by text similarity; the keeper is chosen in pick().
DUPLICATES = [
    ('small-remodels-big-impact-transform-your-home-without-major-overhauls', 'small-remodels-big-impact-transform'),
    ('professional-bathroom-remodel-vs-diy-which-is-better', 'diy-vs-professional-bathroom-remodel'),
    ('converting-to-an-open-floor-plan', 'open-up-your-home-guide-to-converting'),
    ('transforming-your-space-art-of-tilework', '11970-2'),
    ('designing-the-perfect-home-office-addition', 'designing-a-home-office-addition'),
    ('10-questions-to-ask-a-contractor-before-doing-a-home-remodel', '10-questions-to-ask-contractor-before'),
    ('10-materials-for-waterproofing-your-bathroom-remodel', '10-waterproofing-materials-every'),
    ('basement-renovation-restoring-your-home-after-flood', 'recovering-from-flood-how-to-renovate'),
    ('lakefront-home-must-know-tips-to-building', 'building-your-dream-home-must-know-tips'),
    ('ready-for-a-bathroom-plumbing-upgrade', 'is-your-bathroom-plumbing-ready-for'),
    ('choosing-the-right-flooring-material-for-your-home-a-guide-for-2025-remodels', 'choosing-right-flooring-material-for'),
    ('transforming-your-lakefront-home-into-a-million-dollar-property', 'the-secret-to-transforming-your-lakefront-home'),
]
OVERLAPS = [
    ('custom-built-home-cost-in-lake-norman-homeowners-guide', 'custom-built-home-cost-a-realistic-guide-for-lake-norman-homeowners'),
    ('what-to-look-for-in-build-on-your-lot-custom-home-builders', 'build-on-your-lot-custom-home-builders-in-lake-norman'),
    ('what-quality-custom-homes-actually-mean', 'quality-custom-homes-in-lake-norman-what-quality-actually-means-and-how-to-find-a-builder-who-delivers-it'),
    ('building-on-your-own-land-in-lake-norman', 'building-on-your-own-land-in-lake-norman-what-the-process-actually-looks-like'),
    ('top-custom-home-builders-have-in-common', 'what-the-top-custom-home-builders-have-in-common'),
    ('we-build-on-your-lot-here-is-what-that-means-for-you-in-the-lake-norman-area', 'we-build-on-your-lot-in-lake-norman-what-that-promise-actually-looks-like-in-practice'),
    ('build-on-your-lot-homes-lake-norman-financing', 'ground-up-construction-financing-options'),
]

TOPICS = [
    # slug, name, description (shown on the topic page), service link
    ('custom-homes', 'Custom Homes', 'Design, features and what to expect when you build a custom home from Lake Norman to Lake Hickory.', ('Custom Homes', '/custom-homes/')),
    ('build-on-your-lot-land', 'Build on Your Lot & Land', 'Building on land you own: lot readiness, site prep, zoning, waterfront rules and ground up construction.', ('Build on Your Lot', '/custom-homes/build-on-your-lot/')),
    ('renovations', 'Renovations', 'Kitchens, baths, additions, flooring and whole-home renovations, and how to plan them well.', ('Renovations', '/renovations/')),
    ('outdoor-living-adus', 'Outdoor Living & ADUs', 'Porches, decks, outdoor rooms, guest houses and accessory buildings.', ('Outdoor Living', '/outdoor-living/')),
    ('costs-planning', 'Costs & Planning', 'What a build costs, how to budget and finance it, and how to choose and vet a builder.', ('Our Process', '/process/')),
    ('lake-norman-living', 'Lake Norman Living & Towns', 'Life around Lake Norman, and guides to the towns and neighborhoods where we build.', ('Communities', '/communities/')),
]
RULES = [
    ('costs-planning', r'cost|price|pricing|budget|financ|quote|estimate|timeline|questions? to ask|checklist|how to (choose|vet|find)|choos(e|ing) (a|the right) (top |local )?(custom |luxury )?(home )?builder|\bvet\b|compare|contract|mistake|what to (look for|know|expect)|red flag|warranty|reviews'),
    ('outdoor-living-adus', r'outdoor|deck|porch|patio|pool|\badus?\b|accessory|guest house|garage|sunroom|landscap|dock|boathouse|barn|workshop'),
    ('build-on-your-lot-land', r'\blots?\b|\bland\b|ground.?up|site prep|knockdown|tear.?down|rebuild|acre|subdivi|perc|septic|zoning|waterfront lot'),
    ('renovations', r'renovat|remodel|kitchen|bath|addition|flooring|open floor plan|tile|basement|plumbing|\bdiy\b|waterproof|flood|cabinet|countertop|small remodels'),
    ('lake-norman-living', r'living on|living in|pros and cons|moving|relocat|neighborhood|communit|things to do|why more homeowners|denver|iron station|sherrills ford|mooresville|lincolnton|maiden|cornelius|huntersville|davidson|\bhoa\b'),
]


def topic_for(title):
    tl = title.lower()
    for slug, rx in RULES:
        if re.search(rx, tl):
            return slug
    return 'custom-homes'


def norm_words(s):
    return set(re.findall(r'[a-z]{3,}', s.lower())) - {'the', 'and', 'for', 'your', 'what', 'how', 'with', 'lake', 'norman'}


def merge_sections(base_html, other_html):
    """Sections (from one <h2> to the next) of `other` whose heading `base` does not cover,
    and FAQ questions `base` lacks, added to `base`. Returns (html, added headings)."""
    def split(html):
        parts = re.split(r'(<h2[^>]*>.*?</h2>)', html, flags=re.S)
        head, secs = parts[0], []
        for i in range(1, len(parts), 2):
            secs.append((re.sub('<[^>]+>', '', parts[i]).strip(), parts[i] + parts[i + 1]))
        return head, secs
    _, bsecs = split(base_html)
    _, osecs = split(other_html)
    bheads = [norm_words(hh) for hh, _ in bsecs]
    added = []
    extra = []
    faq_i = next((i for i, (hh, _) in enumerate(bsecs) if re.search(r'faq|frequently asked', hh, re.I)), None)
    for hh, body in osecs:
        w = norm_words(hh)
        if re.search(r'faq|frequently asked', hh, re.I) or re.search(r'^(ready|let.s|get started|start your|contact)|confidence|conclusion|final thoughts|next steps?$|work with', hh, re.I):
            continue
        if not w or any(len(w & b) / max(1, len(w | b)) >= 0.4 for b in bheads):
            continue
        extra.append(body)
        added.append(hh)
    if not extra:
        return base_html, added
    # New sections go before the FAQ (or the closing call to action), else at the end.
    if faq_i is not None:
        marker = bsecs[faq_i][1]
        i = base_html.find(marker)
        return base_html[:i] + '\n\n'.join(extra) + '\n\n' + base_html[i:], added
    return base_html + '\n\n' + '\n\n'.join(extra), added


TRUNCATED = re.compile(r'(-(for|every|before|to|the|a|of|transform|converting|ready-for|tips|with|and|in|your))$|^\d+(-\d+)?$')


def looks_truncated(slug):
    return bool(TRUNCATED.search(slug))
