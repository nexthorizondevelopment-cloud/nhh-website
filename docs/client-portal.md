# Client portal: decisions and plan

Status: mockup reviewed (Cummings pilot, Dec 9, 2026). Not built. Nothing on the live site.
Client data is private: mockups stay local, never published or committed with real job data.

## Decisions (Matt, Dec 9, 2026)

| Topic | Decision |
|---|---|
| Where accounts live | WordPress user accounts, managed by NHH staff in WP admin |
| Sign-in | Both: password (client sets their own from an invite link) **and** one-time email sign-in link |
| After hand-off | Account stays on, **read-only**, so clients keep files and warranty info |
| Warranty requests | Clients can submit and track warranty requests in the portal, during warranty (read-only) state too |
| Accounts per job | One login per person (e.g. both spouses), each linked to the same JobTread job |

## Planned design

- **Role:** a custom `nhh_client` role with no wp-admin access, no admin bar and no editing. On sign-in clients go straight to `/my-project/`.
- **Job link:** user meta holds one or more JobTread job ids, and the portal shows only those jobs. Every request checks the signed-in user against the job id on the server.
- **States:** `active` (full portal), `warranty` (read-only: files, photos, schedule history, payments history, warranty contacts; no selections or question box), `disabled`.
- **Admin screen:** "Client Portal" in WP admin. Add a client (name, email, job), send the invite, resend the invite, change the state, see the last sign-in.
- **Invite:** WordPress set-password email. NHH never sees or sets client passwords.
- **Email link sign-in:**
  - single-use, expires after 15 minutes, tied to the account's email;
  - the request form gives the same reply whether or not the email exists, so it doesn't reveal which emails have accounts.
- **Password reset:** standard WordPress "Forgot password?".
- **Security:**
  - lock out sign-in after repeated failed attempts;
  - two-step sign-in required for staff and admin accounts, optional for clients;
  - sign-in and invite log;
  - portal pages are `noindex` and excluded from the page cache (Rocket.net, WP Rocket);
  - the JobTread key stays server-side only.
- **Email delivery:** uses the site's SMTP plugin (one of the two SMTP plugins is due for removal; keep the one that works).

## Warranty requests (planned)

- A Warranty tab with a form:
  - category: plumbing, electrical, heating & air, roof/exterior, windows & doors, drywall & paint, flooring & tile, cabinets & countertops, appliances, other;
  - where in the home;
  - description;
  - date first noticed;
  - photos or video;
  - best times to visit.
- The form shows an emergency note that sends clients to the phone number (704) 966-0510. It does not promise response times.
- Each submission creates a to-do on the client's JobTread job with the files attached. The assignee is to be decided. Status (Received / Scheduled / Resolved) shows back in the portal, and the client gets an email when it changes. The JobTread API calls for this still need confirming before the build.
- Warranty documents: the NHH warranty plus manufacturer warranties and manuals, from a shared JobTread folder.
- The warranty terms and coverage periods shown must come from the NHH warranty document. Nothing is stated on the page without it.

### Routing (Matt, Dec 9, 2026)

- **Renovations:** requests come to NHH. The form creates a to-do on the job in JobTread.
- **Custom homes:** requests go to PWSC, the warranty administrator. The portal will give the PWSC claim instructions from the client's warranty document and will not invent a PWSC link or phone number.
- **Decided (Matt, Dec 9):** custom homes in years 1–2 send requests to NHH. In years 3–10, structural requests go to PWSC and NHH gets a copy.
- **Background:** the website's warranty page (patterns/warranty.php) says NHH remains responsible during years 1–2, including structural, and that PWSC/Zurich backing starts in year 3. Confirm with Matt whether year 1–2 custom-home requests go to NHH or to PWSC, and whether NHH should get a copy of every PWSC request.
- **Waiting on:** the warranty document from Matt.

## Contacts tab (planned, Matt Dec 9, 2026)

- One contact list per job, in three parts:
  - **NHH team:** project manager, superintendent, assistant superintendent and owner;
  - **key trades:** plumber, electrician, HVAC, plus anyone else NHH marks as important on the job;
  - **utility providers.**
- **Team source:** job custom fields in JobTread. "Project Manager" already exists (empty on Cummings). "Superintendent" and "Assistant Superintendent" would be added, but only after Matt approves the JobTread change.
- **Trade source:** vendors on the job's purchase orders, with a way to mark extra contacts. The method (JobTread field or WordPress admin list) is to be decided.
- **Phone numbers:** business numbers only. No individual's personal cell unless NHH chooses to share it.
- **Wording:** for a warranty issue, clients are sent to the Warranty tab first; they call a trade directly for routine service.
- **Cummings pilot:** Plumbing Pros LLC, Leaptrott Electric Inc. (PO pending), Henson HVAC Services (Healthy Mechanical Systems), Duke Energy. The other utilities aren't recorded yet.

## JobTread job fields (created Dec 9, 2026, approved by Matt)

| Field | Type | Id |
|---|---|---|
| Superintendent | option (Todd Crane, Brandon Evans, Caleb) | 22PjZZRKasPk |
| Assistant Superintendent | option (same list) | 22PjZZRZsPXd |
| Electric Provider | text | 22PjZZRnR79p |
| Water & Sewer Provider | text | 22PjZZS24erZ |
| Gas or Propane Provider | text | 22PjZZSCxpi2 |
| Internet Provider | text | 22PjZZSPnDKe |
| Trash & Recycling Provider | text | 22PjZZSb3hRK |
| Warranty Start Date | date | 22PjZZSp86F9 |

Existing fields the portal also reads:
- Project Manager (22PEBLqXfKMS);
- Job Type (22PPMjU4bFcy): New Construction means the custom-home warranty route; Reno, Project and the other types mean the renovation route. Confirm this mapping with Matt.

Source of truth: everything about the job lives in JobTread. WordPress holds only the portal logins, the job link for each user, the warranty and contact overrides, and the welcome note. Utilities are text fields in JobTread, e.g. "Duke Energy · 800-…".

## Payments: lender draws (Matt, Dec 10, 2026)

- **Two sources of payments:**
  - homeowners pay deposits and change orders directly (JobTread invoices);
  - the construction lender funds the rest through draws. Cummings' lender uses a Built draw management report.
- **Exception:** the $95,000 square-footage change order (#17) is the one change order not paid directly by the homeowner.
- **Draw schedule:** the lender funds by budget line after inspection, not on the 11-draw schedule in JobTread's "Progress Draw" tasks. The portal shows the lender's funded draws and the released-but-not-drawn amount, not fixed draw dates.
- **Cummings as of the Dec 2, 2026 report:**
  - budget $1,512,940.79;
  - funded $205,436.98 (Draws 1, 5, 7, 8, 9);
  - released and ready to draw $55,205.43;
  - lender's percent complete 17%.
  - Combined with $114,104.85 paid by the homeowners, $319,541.83 has been paid to date.
- **Lender report data:** the report contains the borrower's address and phone. It stays private and is never committed or published.
- **Open:** how lender draws get into the portal. Options: record each funded draw in JobTread, or upload the lender report on the WordPress Client Portal screen after each draw. Whether Built has an API is unverified.

## Open decisions

- How logs and files get shared with clients: a share checkbox or a shared folder.
- Whether to show the contract total and remaining balance.
- Phase names and grouping.
- The six open past-due selection tasks on Cummings.
- Warranty: who gets new requests assigned, which statuses to show, and where the NHH warranty document lives.
- Later: create the account automatically when a JobTread job reaches a stage.

## Build (nhh-core 0.6.45, Dec 10, 2026)

Approved by Matt on Dec 10. Decisions:
- every daily-log photo is shared; files are shared with a "Client" file tag in JobTread (created, id 22PjbSreC8M2);
- lender draws are recorded as payments in JobTread;
- the Payments tab shows the contract total and remaining balance;
- warranty requests are assigned to the job's Project Manager.

Code, in `nhh-core/includes/portal/`:
- `data.php`: JobTread queries and shaping. Cached 10 min. Internal-looking tasks (orders, draws, bids, vendor, personal) are hidden. Phases come from task groups.
- `accounts.php`: the Client role, states, password and one-time email-link sign-in, lockout, no wp-admin for clients, and the My Project page (created as a draft, noindex, not cached).
- `admin.php`: the Client Portal screen (add a client, invite, state, preview, per-job options, refresh).
- `warranty.php`: requests become JobTread to-dos with photos (upload requests), assigned to the PM, with PWSC routing from year 3 for custom-home structural items.
- `view.php`: the [nhh_portal] page with 8 tabs and the NWS weather card.

Local test (stand-in JobTread answers; real Cummings data shapes):
- sign-in: password, wrong password, turned-off account, email link (works once), lockout messages;
- clients can't reach wp-admin; a client can't open another job;
- internal tasks hidden; tabs and phone layout fit with no sideways scroll;
- a warranty request creates a to-do with the photo, assigned to the PM;
- the admin screen and staff preview work.

Not testable locally: real JobTread reads (no key on the test site), real photo and file links, NWS weather (blocked here) and email delivery.

## Before the pilot (Matt)
- Install nhh-core 0.6.45. Nothing shows to the public: the My Project page stays a draft.
- On the Cummings job in JobTread:
  - group tasks into phases (task groups);
  - fill in Project Manager, Superintendent and the utility fields;
  - tag the files to share with "Client";
  - record the lender draws as payments, with "Draw" or "Lender" in the description;
  - check off the past selection tasks.
- Client Portal → Preview as client to review it, then publish My Project and invite Chris and Michele.
