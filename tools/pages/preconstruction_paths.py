import html
E=html.escape
paths=[
 ('land','I\'m buying land','Buying land','custom',[
  ('Before you buy',"Call us while you're still deciding. We can look at a property you're considering and tell you what it will take to build there, before you've committed to the land or paid for plans. Setbacks, easements, slope, soil and utilities all shape where the house can sit and what the site work will cost. On a lake or view lot, we also look at where the house should sit for the view, how the land falls away, and any shoreline buffer rules. Well and septic needs can decide where the house goes. Still looking? We can help you find a home site."),
  ('Study the lot','Zoning, setbacks, easements, HOA rules, utilities and tap fees, and the soil evaluation and site work needed.'),
  ('Design the home','Our architect and interior designer design the home around the lot, the views and the way you live. Bring plans you have, start from one of ours, or design from scratch.'),
  ('Price it','The house, the site work, permits and utility fees, priced in detail.'),
  ('Decide','We present the Construction Agreement.'),
 ],['A lot evaluation','Floor plan and elevations','Interior design selections and allowances','Site work, permit and utility fees','A detailed construction budget','A Construction Agreement to review']),
 ('lot','I own a lot or have plans','Own a lot or have plans','lot',[
  ('Walk the lot','Before anything is drawn, we walk your land and look at grading, drainage, soil, setbacks, utility access, and where the light and views are.'),
  ('Fit the plans','If you already have plans, we adapt them to your lot, your goals and your budget. If not, we start from one of ours or design from scratch.'),
  ('Interior design','Our interior designer works through the finishes with you, from cabinetry and countertops to tile, fixtures and appliances, and sets allowances that match them.'),
  ('Price it','We price your plans with our subcontractors and suppliers.'),
  ('Decide','We present the Construction Agreement.'),
 ],['A lot evaluation','Floor plan and elevations, fitted to your lot','Interior design selections and allowances','Site work, permit and utility fees','A detailed construction budget','A Construction Agreement to review']),
 ('renovation','I\'m renovating my home','Renovating','renovation',[
  ('Study the house','We look at what you want to change and what the house can support. Older wiring, plumbing or HVAC may need updating where we work.'),
  ('Design the new spaces','Our architect and interior designer work with you on the new layout and the finishes. Engineers handle structural changes, such as removing a wall.'),
  ('Price it and plan the order of work','We price the plans and selections, and work out which phases affect the rooms you use every day. Some families stay through a renovation; with a whole-house renovation, many live elsewhere for part of the project. We plan around your situation.'),
  ('Decide','We present the Construction Agreement.'),
 ],['A house evaluation','The new layout','Interior design selections and allowances','A detailed construction budget and the order of work','A Construction Agreement to review']),
]
out=['<div class="nhh-paths" id="paths">','<div class="nhh-paths__choose" role="tablist" aria-label="Where are you starting?">']
for i,(key,label,short,formkind,steps,dels) in enumerate(paths):
    out.append(f'<button type="button" class="nhh-paths__btn" role="tab" id="path-tab-{key}" aria-controls="path-{key}" data-path="{key}" aria-selected="{"true" if i==0 else "false"}">{E(label)}</button>')
out.append('</div>')
for key,label,short,formkind,steps,dels in paths:
    n=len(steps)
    out.append(f'<section class="nhh-paths__path" id="path-{key}" data-path="{key}" aria-labelledby="path-tab-{key}">')
    out.append(f'<h3 class="nhh-paths__heading">{E(label)}</h3>')
    out.append(f'<div class="nhh-journey nhh-journey--paths" style="--steps:{n}"><div class="nhh-journey__track"><span class="nhh-journey__progress"></span></div>')
    out.append(f'<ol class="nhh-journey__nodes" role="tablist" aria-label="{E(short)}: the steps">')
    for j,(t,_) in enumerate(steps,1):
        out.append(f'<li class="nhh-journey__node"><button type="button" class="nhh-journey__tab" id="{key}-tab-{j}" aria-controls="{key}-panel-{j}" aria-selected="{"true" if j==1 else "false"}"><span class="nhh-journey__num">{j}</span><span class="nhh-journey__label">{E(t)}</span></button></li>')
    out.append('</ol><div class="nhh-journey__panels">')
    for j,(t,body) in enumerate(steps,1):
        out.append(f'<section class="nhh-journey__panel" id="{key}-panel-{j}" aria-labelledby="{key}-tab-{j}"><p class="nhh-journey__kicker">Step {j} of {n}</p><h4 class="nhh-journey__title">{E(t)}</h4><p class="nhh-journey__summary">{E(body)}</p></section>')
    out.append('</div><div class="nhh-journey__nav"><button type="button" class="nhh-journey__prev">Previous step</button><button type="button" class="nhh-journey__next">Next step</button></div></div>')
    out.append('<div class="nhh-paths__end"><p class="nhh-paths__end-title">What you\'ll have at the end</p><ul class="nhh-paths__checks">'+''.join(f'<li>{E(d)}</li>' for d in dels)+'</ul></div>')
    out.append('</section>')
out.append('</div>')
open('/tmp/preconstruction-paths.html','w').write('\n'.join(out))
print('ok', sum(len(x) for x in out))
