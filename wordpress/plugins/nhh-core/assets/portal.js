/* Client portal tabs (nhh-core 0.6.45). Works without JavaScript: every pane is a section with an id. */
(function () {
	var root = document.querySelector('.nhh-p-tabs');
	if (!root) { return; }
	var tabs = root.querySelectorAll('[data-tab]');
	function show(id, focus) {
		var pane = document.getElementById(id);
		if (!pane || !pane.classList.contains('nhh-p-pane')) { return; }
		document.querySelectorAll('.nhh-p-pane').forEach(function (p) { p.classList.toggle('is-on', p === pane); });
		tabs.forEach(function (t) { t.setAttribute('aria-selected', t.getAttribute('data-tab') === id ? 'true' : 'false'); });
		if (focus) { root.scrollIntoView({ behavior: 'smooth', block: 'start' }); }
	}
	document.documentElement.classList.add('nhh-p-js');
	document.addEventListener('click', function (e) {
		var a = e.target.closest('[data-tab],[data-go]');
		if (!a) { return; }
		e.preventDefault();
		var id = a.getAttribute('data-tab') || a.getAttribute('data-go');
		history.replaceState(null, '', '#' + id);
		show(id, a.hasAttribute('data-go'));
	});
	if (location.hash) { show(location.hash.slice(1), false); }
})();
