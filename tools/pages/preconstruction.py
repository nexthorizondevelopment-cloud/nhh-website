paths=open('/tmp/preconstruction-paths.html').read()
IMG="<?php echo esc_url( get_theme_file_uri( 'assets/images/projects/%s' ) ); ?>"
def img(f): return IMG % f
TEAM="<?php echo esc_url( get_theme_file_uri( 'assets/images/team/%s' ) ); ?>"
teaser=('<a class="nhh-ask-teaser nhh-ask-teaser--chip" href="#ask"><span class="nhh-ask-teaser__faces">'
  + '<img src="' + (TEAM % 'tara-setzer.webp') + '" alt="Tara Setzer" width="56" height="56"/>'
  + '<img src="' + (TEAM % 'kathryn-arthur.webp') + '" alt="Kathryn Arthur" width="56" height="56"/></span>'
  + '<span class="nhh-ask-teaser__text"><span class="nhh-ask-teaser__kicker">New</span><strong>Ask our designers</strong>'
  + '<span>Color, finishes and trends</span></span>'
  + '<span class="nhh-ask-teaser__go" aria-hidden="true">&rarr;</span></a>')
icons={
'property':'<svg viewBox="0 0 48 48" aria-hidden="true"><path d="M6 38 L18 20 L26 30 L32 22 L42 38 Z"/><circle cx="34" cy="12" r="4"/><path d="M4 42 H44"/></svg>',
'design':'<svg viewBox="0 0 48 48" aria-hidden="true"><rect x="6" y="8" width="36" height="30" rx="2"/><path d="M6 20 H26 V38"/><path d="M26 28 H42"/><path d="M14 8 V20"/></svg>',
'budget':'<svg viewBox="0 0 48 48" aria-hidden="true"><rect x="10" y="6" width="28" height="36" rx="2"/><path d="M16 14 H32 M16 21 H32 M16 28 H25"/><path d="M29 33 L32 36 L37 30"/></svg>',
'decide':'<svg viewBox="0 0 48 48" aria-hidden="true"><path d="M12 6 H30 L38 14 V42 H12 Z"/><path d="M30 6 V14 H38"/><path d="M17 34 C20 30 22 38 25 33 S30 31 32 34"/></svg>',
}
how=[('property','The property','We check zoning, setbacks, easements and any HOA or architectural review rules. We line up utilities and tap fees, and arrange the soil evaluation and site work needed to study the lot. For a renovation, we study how the house is built and what can change.'),
('design','The design','Led by your project manager, our architect, drafter and interior designer work with you on the floor plan, the exterior architecture and the interiors: cabinetry, countertops, tile, fixtures and appliances. Engineers handle any structural changes.'),
('budget','The budget','We price your plans and selections with our subcontractors and suppliers, set allowances with you, and spell out site work, permit and utility fees. You get a detailed construction budget.'),
('decide','Your decision','At the end we present a Construction Agreement. That\'s when you decide whether to move forward.')]
howhtml='<ul class="nhh-dd-how">'+''.join(f'<li class="nhh-dd-how__item"><span class="nhh-dd-how__icon">{icons[k]}</span><h3 class="nhh-dd-how__title">{t}</h3><p>{b}</p></li>' for k,t,b in how)+'</ul>'
flow='<ol class="nhh-dd-flow" aria-label="Where Design &amp; Discovery fits"><li><span class="nhh-dd-flow__n">1</span><span class="nhh-dd-flow__t">First conversation</span><span class="nhh-dd-flow__s">Complimentary</span></li><li class="is-here"><span class="nhh-dd-flow__n">2</span><span class="nhh-dd-flow__t">Design &amp; Discovery</span><span class="nhh-dd-flow__s">Design, plans and budget</span></li><li><span class="nhh-dd-flow__n">3</span><span class="nhh-dd-flow__t">Construction Agreement</span><span class="nhh-dd-flow__s">You decide</span></li><li><span class="nhh-dd-flow__n">4</span><span class="nhh-dd-flow__t">Permits and build</span><span class="nhh-dd-flow__s">We build what was planned</span></li></ol>'
details=[('water-edge-kitchen.webp','Sage cabinetry to the ceiling around a wood island at Water Edge'),('waterford-range.webp','A brass-trimmed range hood at Waterford'),('water-edge-bath.webp','A freestanding tub under the window, beside a wood-lined shower, at Water Edge'),('waterford-powder.webp','Botanical wallpaper, brass and a painted vanity in the Waterford powder room')]
strip='<ul class="nhh-dd-strip">'+''.join(f'<li><figure><img src="{img(f)}" alt="{a}" loading="lazy" width="2000" height="1333"/><figcaption>{a}</figcaption></figure></li>' for f,a in details)+'</ul>'
starts=[('We meet','We visit you at the property or your home, or meet by video call.'),('Scope and budget range','Together we write a scope of work and set a budget range for the project.'),('The services you need',"We work out which Design &amp; Discovery services your project needs. A lot you're considering, plans you already have and a whole-house renovation each need different work."),('Your estimate','We give you an estimate for Design &amp; Discovery before you commit to anything.')]
starthtml='<ol class="nhh-dd-start">'+''.join(f'<li><span class="nhh-dd-start__n">{i}</span><h3>{t}</h3><p>{b}</p></li>' for i,(t,b) in enumerate(starts,1))+'</ol>'
faq=[('Do I need plans to start?','No. Many clients start with a lot, a list of what they want and a budget range.'),('Can you look at land before I buy it?',"Yes, and it's often the best time to call, before you've committed to land or paid for plans."),("Can I use my own architect's plans?",'Yes. We review them against your lot and your budget and adapt them where the site calls for it.'),('How long does Design &amp; Discovery take?','It depends on the size and scope of the project. We set a schedule with you at the start.'),('Am I committed to building with you?','You decide at the end, when we present the Construction Agreement.'),('Can I stay in my house during a renovation?','It depends on the scope. We talk it through during Design &amp; Discovery and plan the order of the work around it.')]
faqhtml='\n\n'.join(f'<!-- wp:details -->\n<details class="wp-block-details"><summary>{q}</summary><!-- wp:paragraph -->\n<p>{a}</p>\n<!-- /wp:paragraph --></details>\n<!-- /wp:details -->' for q,a in faq)
SEC='<!-- wp:group {%s"style":{"spacing":{"padding":{"top":"var:preset|spacing|section","bottom":"var:preset|spacing|section"}}},"layout":{"type":"constrained"}} -->\n<div class="wp-block-group%s" style="padding-top:var(--wp--preset--spacing--section);padding-bottom:var(--wp--preset--spacing--section)">'
def sec(warm=False,anchor=''):
    a=('"anchor":"%s",'%anchor) if anchor else ''
    bg='"align":"full","backgroundColor":"surface-warm",' if warm else ''
    cls=' alignfull has-surface-warm-background-color has-background' if warm else ''
    idattr=(' id="%s"'%anchor) if anchor else ''
    return (SEC%(a+bg,cls)).replace('<div class="wp-block-group','<div'+idattr+' class="wp-block-group',1)
END='</div>\n<!-- /wp:group -->'
def eyebrow(t): return f'<!-- wp:paragraph {{"className":"is-style-eyebrow","textColor":"horizon-blue"}} -->\n<p class="is-style-eyebrow has-horizon-blue-color has-text-color">{t}</p>\n<!-- /wp:paragraph -->'
def h2(t): return f'<!-- wp:heading {{"className":"nhh-measure-wide"}} -->\n<h2 class="wp-block-heading nhh-measure-wide">{t}</h2>\n<!-- /wp:heading -->'
def p(t,lg=False):
    if lg: return f'<!-- wp:paragraph {{"className":"nhh-measure","fontSize":"body-lg","style":{{"typography":{{"fontWeight":"300","lineHeight":"1.65"}}}}}} -->\n<p class="nhh-measure has-body-lg-font-size" style="font-weight:300;line-height:1.65">{t}</p>\n<!-- /wp:paragraph -->'
    return f'<!-- wp:paragraph {{"className":"nhh-measure"}} -->\n<p class="nhh-measure">{t}</p>\n<!-- /wp:paragraph -->'
def html_(x): return '<!-- wp:html -->\n'+x+'\n<!-- /wp:html -->'
parts=[]
parts.append('''<?php
/**
 * Title: Design & Discovery (preconstruction) page
 * Slug: nhh/preconstruction
 * Categories: nhh-pages
 * Description: /preconstruction/ (0.6.61): luxury design and preconstruction, three starting paths, how it starts, the design team, Ask our designers, questions and the inquiry form. Copy approved by Matt, December 11, 2026.
 *
 * @package NHH_Theme
 */
?>''')
# hero
parts.append('<!-- wp:group {"align":"full","className":"nhh-dd-hero","backgroundColor":"surface-warm","style":{"spacing":{"padding":{"top":"150px","bottom":"72px"}}},"layout":{"type":"constrained","contentSize":"1240px"}} -->\n<div class="wp-block-group alignfull nhh-dd-hero has-surface-warm-background-color has-background" style="padding-top:150px;padding-bottom:72px"><!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":{"left":"64px","top":"40px"}}}} -->\n<div class="wp-block-columns are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center","width":"52%"} -->\n<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:52%">'
 + html_(teaser) + '\n\n'
 + eyebrow('Luxury home design and preconstruction')
 + '\n\n<!-- wp:heading {"level":1} -->\n<h1 class="wp-block-heading">Design &amp; Discovery: luxury design, planned and priced before we build</h1>\n<!-- /wp:heading -->\n\n'
 + p('Every luxury custom home and major renovation we take on starts here. Before anyone breaks ground or opens a wall, our design team shapes the home around your property and the way you live: the layout, the views, the architecture and every finish. Then we price it in detail, so you decide about construction with real plans and real numbers in front of you.',True)
 + '\n\n<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"32px"}}}} -->\n<div class="wp-block-buttons" style="margin-top:32px"><!-- wp:button -->\n<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#paths">Choose your starting point</a></div>\n<!-- /wp:button -->\n\n<!-- wp:button {"className":"is-style-outline"} -->\n<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="#inquiry">Start a conversation</a></div>\n<!-- /wp:button --></div>\n<!-- /wp:buttons --></div>\n<!-- /wp:column -->\n\n<!-- wp:column {"verticalAlignment":"center","width":"48%"} -->\n<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:48%"><!-- wp:image {"sizeSlug":"full","className":"nhh-dd-hero__img"} -->\n<figure class="wp-block-image size-full nhh-dd-hero__img"><img src="'+img('waterford-open-kitchen.webp')+'" alt="An open kitchen and living area under a skylight in the Waterford renovation" width="2000" height="1334"/></figure>\n<!-- /wp:image --></div>\n<!-- /wp:column --></div>\n<!-- /wp:columns -->\n\n'+html_(flow)+'</div>\n<!-- /wp:group -->')
# why
parts.append(sec()+eyebrow('Why we plan first')+'\n\n'+h2('In a luxury home, the details are the point')+'\n\n'+p('In a luxury home, the details are the point: the ceiling heights, the windows framing the lake, the cabinetry, the tile, the way one room opens to the next. Those decisions deserve time before construction, not in the middle of it. Design &amp; Discovery is where they are designed, drawn and priced, along with what the property needs: site work on a sloped lot, a beam where a wall comes out, allowances that match the finishes you want.',True)+'\n\n'+html_(strip)+END)
# how
parts.append(sec(True)+eyebrow('How it works')+'\n\n'+h2('How Design &amp; Discovery works')+'\n\n'+html_(howhtml)+END)
# paths
parts.append(sec(anchor='start')+eyebrow('Where are you starting?')+'\n\n'+h2('Choose your starting point')+'\n\n'+p('Pick the one that fits. Each path shows the steps, what happens in each, and what you will have at the end.',True)+'\n\n'+html_(paths)+END)
# how it starts
parts.append(sec(True)+eyebrow('How it starts')+'\n\n'+h2('How it starts, and what it costs')+'\n\n'+html_(starthtml)+'\n\n'+p('Design &amp; Discovery is a separate agreement from construction.')+END)
# team
parts.append(sec()+eyebrow('Who you work with')+'\n\n'+h2('Your design team')+'\n\n'+p('Your project manager leads Design &amp; Discovery, with our project coordinator keeping selections and paperwork on track, and our architect, drafter and interior designers, with engineers as needed.',True)+'\n\n<!-- wp:shortcode -->\n[nhh_team_cards names="Dave Huber,Christina Geiger,Kathryn Arthur,Tara Setzer"]\n<!-- /wp:shortcode -->\n\n<!-- wp:paragraph {"className":"is-style-arrow-link"} -->\n<p class="is-style-arrow-link"><a href="/our-team/">Meet the whole team</a></p>\n<!-- /wp:paragraph -->'+END)
# ask
parts.append(sec(True,'ask')+eyebrow('Ask our designers')+'\n\n'+h2('Ask our designers')+'\n\n'+p('Color, finishes, trends and the decisions that make a home feel finished. Our designers answer the questions homeowners ask them most.',True)+'\n\n<!-- wp:shortcode -->\n[nhh_ask_designers]\n<!-- /wp:shortcode -->'+END)
# faq
parts.append('<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|section","bottom":"48px"}}},"layout":{"type":"constrained","contentSize":"840px"}} -->\n<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--section);padding-bottom:48px"><!-- wp:heading -->\n<h2 class="wp-block-heading">Design &amp; Discovery questions</h2>\n<!-- /wp:heading -->\n\n'+faqhtml+END)
# inquiry
parts.append("<?php $nhh_inquiry_fit = 'Tell us where you are: a property you&rsquo;re considering, a lot you own, or the house you want to change. It takes a couple of minutes, and you don&rsquo;t need plans to start.'; require __DIR__ . '/inquiry.php'; ?>")
open(__import__('os').path.join(__import__('os').path.dirname(__file__),'../../wordpress/themes/nhh-theme/patterns/preconstruction.php'),'w').write('\n\n'.join(parts)+'\n')
print('written')
