# JobTread → website project sync (nhh-core 0.6.18)

Code: `wordpress/plugins/nhh-core/includes/jobtread-sync.php`. Settings → JobTread in WordPress (one page: the grant key and inquiries at the top, project pages below).

## JobTread setup (done 2026-12-08)
- Job custom fields: **Website** (Off / Under Construction / Completed), **Website Name for Public**, **Website Type** (Custom Home, Renovation, Addition, Outdoor Living, ADU), **Website Town** (picklist of service towns), **Website Summary**.
- File tag **Website** (id 22PjUxrB3QGi). Only image files with this tag are published.
- File tag **Website Cover** (id 22PjV95SA7WX): the header photo and thumbnail (otherwise the newest photo). A photo with only this tag is also published.
- Organization ID 22P95s88xVD9.

## What the sync does (hourly, WP-Cron; "Save and sync now" runs it at once)
- Jobs with Website = Under Construction or Completed become `nhh_project` posts (meta `_nhh_jt_job`).
  Title = public name; content = summary; status/type/town taxonomies set; menu_order 0 (under construction first).
- Jobs are fetched first, then each job's tagged photos in a separate query (JobTread returns HTTP 413 for one combined query). Tagged photos are downloaded at 2048 px from JobTread's image service (no GPS data; EXIF stripped as a safeguard),
  skipped if under 1200 px on the long side, alt text "Type in Town, NC: Name, date". Up to 25 new photos per run;
  the rest follow 2 minutes later.
- Untagging a photo in JobTread removes it from the page. Setting Website to Off unpublishes the page (draft).
- Synced project pages show "Build updates": photos grouped by daily-log date, newest first; cards show "Updated N days ago".
- Nothing else from JobTread is published: no client names, addresses, notes, prices or untagged files.

## Grant key
Created by Matt in JobTread (Profile → Grants), pasted only into Settings → JobTread. JobTread expires keys unused for 90 days; the hourly sync keeps it alive.
