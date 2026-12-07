"""Writes the icon CSS appended to style.css. Simple original line icons, 24x24, 1.6 stroke."""
import urllib.parse
P={
'home':'<path d="M3 11.5 12 4l9 7.5"/><path d="M5.5 9.5V20h13V9.5"/><path d="M10 20v-5.5h4V20"/>',
'lot':'<path d="M12 21s-6-5.6-6-10a6 6 0 0 1 12 0c0 4.4-6 10-6 10z"/><circle cx="12" cy="11" r="2.2"/>',
'plan':'<rect x="3.5" y="4.5" width="17" height="15" rx="1"/><path d="M3.5 10h9v9.5"/><path d="M12.5 14.5h8"/><path d="M8 10v3"/>',
'key':'<circle cx="8" cy="12" r="4"/><path d="M12 12h9"/><path d="M18 12v3"/><path d="M15.5 12v2"/>',
'hammer':'<path d="M14 6 9.5 10.5"/><path d="m12 4 6 6-2.5 2.5-6-6z"/><path d="m10.5 9.5-7 7 2 2 7-7"/>',
'crane':'<path d="M6 21V4h2v17"/><path d="M4 21h8"/><path d="M8 5h12"/><path d="M8 9l4-4"/><path d="M17 5v5"/><rect x="15.5" y="10" width="3" height="3"/>',
'shield':'<path d="M12 3 5 6v5.5c0 4.2 3 7.8 7 9.5 4-1.7 7-5.3 7-9.5V6z"/><path d="m9 12 2.2 2.2L15.5 10"/>',
'star':'<path d="m12 3.5 2.6 5.3 5.9.9-4.3 4.1 1 5.8L12 16.9l-5.2 2.7 1-5.8-4.3-4.1 5.9-.9z"/>',
'flag':'<path d="M5 21V4"/><path d="M5 4.5h12l-2.5 4 2.5 4H5"/>',
'award':'<circle cx="12" cy="9" r="5.5"/><path d="m8.5 13.5-1.5 7 5-2.5 5 2.5-1.5-7"/>',
'chat':'<path d="M4 5.5h16v10H9l-4.5 4v-4H4z"/><path d="M8 9.5h8M8 12.5h5"/>',
'calendar':'<rect x="3.5" y="5" width="17" height="15" rx="1"/><path d="M3.5 9.5h17M8 3v4M16 3v4"/><path d="m9 14.5 2 2 4-4"/>',
'waves':'<path d="M3 9c2 0 2-1.5 4.5-1.5S9.5 9 12 9s2.5-1.5 4.5-1.5S19 9 21 9"/><path d="M3 13c2 0 2-1.5 4.5-1.5S9.5 13 12 13s2.5-1.5 4.5-1.5S19 13 21 13"/><path d="M3 17c2 0 2-1.5 4.5-1.5S9.5 17 12 17s2.5-1.5 4.5-1.5S19 17 21 17"/>',
'sun':'<circle cx="12" cy="12" r="4"/><path d="M12 2.5v2.5M12 19v2.5M2.5 12H5M19 12h2.5M5.3 5.3 7 7M17 17l1.7 1.7M5.3 18.7 7 17M17 7l1.7-1.7"/>',
'users':'<circle cx="9" cy="8.5" r="3.2"/><path d="M3 20c0-3.3 2.7-6 6-6s6 2.7 6 6"/><circle cx="17" cy="9.5" r="2.5"/><path d="M15.5 14.4c3 .3 5.5 2.6 5.5 5.6"/>',
'check':'<path d="m5 12.5 4.5 4.5L19 7.5"/>',
'sparkle':'<path d="M12 3v4M12 17v4M3 12h4M17 12h4M6 6l2.5 2.5M15.5 15.5 18 18M6 18l2.5-2.5M15.5 8.5 18 6"/>',
'phone':'<path d="M5 4h4l1.5 4.5-2.3 1.5a11 11 0 0 0 5.8 5.8l1.5-2.3L20 15v4a1.5 1.5 0 0 1-1.6 1.5C10.6 20 4 13.4 3.5 5.6A1.5 1.5 0 0 1 5 4z"/>',
}
def uri(inner):
    svg=f'<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="black" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">{inner}</svg>'
    return 'url("data:image/svg+xml,'+urllib.parse.quote(svg,safe=' =:/-.,')+'")'
out=['/* ---------- Icons (original line icons; add class nhh-icon--NAME to an "Icon card" group or a heading) ---------- */']
for n,i in P.items(): out.append(f'.nhh-icon--{n} {{ --nhh-icon: {uri(i)}; }}')
open('/tmp/icons.css','w').write('\n'.join(out)+'\n')
print(len(P))
