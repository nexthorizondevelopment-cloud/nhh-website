"""Interactive 7-step journey for the Process page (theme 0.6.27).

Plain HTML that reads well without JavaScript (all steps listed); assets/js/journey.js turns it
into a clickable stepper. Text is drawn from the Process page copy below it.
"""
from blocks import E, band, eyebrow, h, lead

PHASES = [('Plan', 1, 3), ('Approve & build', 4, 5), ('Move in', 6, 7)]

STEPS = [
    ('Share your vision', 'A complimentary conversation about your goals, lifestyle, budget and timeline.',
     ['Your ideas, inspiration photos and wish list', 'A rough budget range', 'Your lot or home details, if you have them'],
     ['Ballpark price ranges, upfront', 'An outline of the process and timeline', 'The best next step for your project'],
     'Complimentary, no obligation'),
    ('Design & discovery', 'You work with our project manager, architect, drafter and interior designer to turn your ideas into a plan and a budget you can trust.',
     ['Feedback on layouts and elevations', 'A general direction for your selections'],
     ['Evaluate your land, or help you find a home site', 'Feasibility check against your budget', 'Sketches, floor plan, elevations and allowances', 'Sitework, permit and utility fees spelled out'],
     'Typically $2,500+ by the hours involved, separate from the construction agreement'),
    ('Construction agreement', 'Everything is agreed in writing, so you start construction with complete clarity.',
     ['Review the final scope, schedule and budget', 'Sign and make the deposit for drawings, permits and site plan'],
     ['Detailed cost analysis', 'Payment schedule and milestones', 'Project timeline', 'Your task list for selections during the build'],
     'Construction deposit: 15% of the contract price'),
    ('Permits & approvals', 'We handle the paperwork with the county, the HOA and the utilities.',
     ['Very little: we keep you posted as approvals come in'],
     ['Building permit applications and zoning checks', 'HOA and covenant reviews', 'Health department (septic) and site permits', 'Utility connection permits'],
     'We coordinate with every authority'),
    ('Build', 'We manage the construction and keep you informed and involved the whole way.',
     ['Weigh in on refinements, priced upfront', 'Visit the site, or watch on the optional job site camera'],
     ['Sitework, foundation and utility coordination', 'Inspections and our own quality checks', 'Bi-weekly progress, budget and timeline updates', 'A clean, secure site'],
     'Bi-weekly updates by Zoom and site visits'),
    ('Certificate of occupancy', 'Final inspections, a full walkthrough and a smooth move-in.',
     ['Walk through the finished home with us', 'Move in'],
     ['Punch list and final inspections', 'Occupancy permit', 'Systems orientation, manuals and warranty review', 'Professional deep cleaning and a digital record of selections'],
     'Check-ins during your first months'),
    ('Celebrate beginnings', 'Your new home deserves a party, and the people who built it get to see it.',
     ['Invite your friends and family', 'Enjoy your new home'],
     ['Host a housewarming celebration at our expense', 'Welcome back the craftspeople who built your home'],
     'Housewarming on us'),
]


def _li(items):
    return ''.join(f'<li>{E(x)}</li>' for x in items)


def journey_html():
    nodes, panels = [], []
    for i, (title, summary, you, we, note) in enumerate(STEPS, 1):
        phase = next(n for n, a, b in PHASES if a <= i <= b)
        nodes.append(
            f'<li class="nhh-journey__node" data-phase="{E(phase)}">'
            f'<button type="button" class="nhh-journey__tab" id="journey-tab-{i}" aria-controls="journey-panel-{i}" aria-selected="{"true" if i == 1 else "false"}">'
            f'<span class="nhh-journey__num">{i}</span><span class="nhh-journey__label">{E(title)}</span></button></li>')
        panels.append(
            f'<section class="nhh-journey__panel" id="journey-panel-{i}" aria-labelledby="journey-tab-{i}" data-step="{i}">'
            f'<p class="nhh-journey__kicker">Step {i} of 7 · {E(phase)}</p>'
            f'<h3 class="nhh-journey__title">{E(title)}</h3>'
            f'<p class="nhh-journey__summary">{E(summary)}</p>'
            f'<div class="nhh-journey__cols"><div><p class="nhh-journey__who">What we do</p><ul>{_li(we)}</ul></div>'
            f'<div><p class="nhh-journey__who">What you do</p><ul>{_li(you)}</ul></div></div>'
            f'<p class="nhh-journey__note">{E(note)}</p>'
            f'<p class="nhh-journey__more"><a href="#step-{i}">Full details for step {i}</a></p>'
            f'</section>')
    phases = ''.join(f'<li style="--span:{b - a + 1}">{E(n)}</li>' for n, a, b in PHASES)
    return ('<!-- wp:html -->\n'
            '<div class="nhh-journey">\n'
            f'<ol class="nhh-journey__phases" aria-hidden="true">{phases}</ol>\n'
            '<div class="nhh-journey__track"><span class="nhh-journey__progress"></span></div>\n'
            f'<ol class="nhh-journey__nodes" role="tablist" aria-label="The 7 steps">{"".join(nodes)}</ol>\n'
            f'<div class="nhh-journey__panels">{"".join(panels)}</div>\n'
            '<div class="nhh-journey__nav"><button type="button" class="nhh-journey__prev">Previous step</button>'
            '<button type="button" class="nhh-journey__next">Next step</button></div>\n'
            '</div>\n<!-- /wp:html -->')


def journey_section():
    return band([eyebrow('The process at a glance'), h(2, 'Seven Steps, No Surprises'),
                 lead('Click a step to see what happens, what we handle and what we need from you. The full details for every step follow below.'),
                 journey_html()], warm=True, anchor='journey')
