/* Answers the page's calls to exec.php in the browser, so examples/preview.html runs without a server. Made-up data
 * only. Changes are kept in memory until the page reloads. */
(function () {
  var settings = { LOG_LEVEL: 'warnings', BROWSE_SORT: 'oldest', ORDER: '', GLOBAL_SCHEDULE: '*/15 * * * *' };
  var items = [
    { id: 'front', cfg: { NAME: 'Front cameras', ENABLED: 'yes', FOLDER: '/mnt/pool/cameras/front', SCHEDULE: 'global', KEEP: '7' }, problem: '' },
    { id: 'garage', cfg: { NAME: 'Garage', ENABLED: 'no', FOLDER: '/mnt/disk1/garage', SCHEDULE: '0 * * * *', KEEP: '2' }, problem: '' },
    { id: 'archive', cfg: { NAME: 'Archive', ENABLED: 'yes', FOLDER: '/mnt/pool/archive', SCHEDULE: 'disabled', KEEP: '30' },
      problem: 'The folder /mnt/pool/archive is not there' }
  ];
  var log = '2026-12-01 03:00:01 [Front cameras] deleted 31 file(s), 1.1 GB\n2026-12-02 03:00:02 [Garage] warning: still 1.2 GB over the limit';
  function reply(o, code) { return Promise.resolve(new Response(JSON.stringify(o), { status: code || 200, headers: { 'Content-Type': 'application/json' } })); }
  var realFetch = window.fetch.bind(window);
  window.fetch = function (url, opts) {
    if (String(url).indexOf('exec.php') < 0) return realFetch(url, opts);
    var post = opts && opts.method === 'POST', q = post ? new URLSearchParams(opts.body) : new URL(url, location.href).searchParams, a = q.get('action');
    if (a === 'status') return reply({ now: Math.floor(Date.now() / 1000), settings: JSON.parse(JSON.stringify(settings)), items: JSON.parse(JSON.stringify(items)), log: log });
    if (a === 'save-settings') { ['LOG_LEVEL', 'BROWSE_SORT', 'ORDER'].forEach(function (k) { if (q.has(k)) settings[k] = q.get(k); });
      if (q.has('ORDER')) { var ids = q.get('ORDER').split(','); items.sort(function (x, y) { return ids.indexOf(x.id) - ids.indexOf(y.id); }); }
      return reply({ ok: true }); }
    if (a === 'save-item') {
      var name = (q.get('NAME') || '').trim();
      if (/["\\`$]/.test(name)) return reply({ error: 'Invalid name: up to 80 characters, without quotes, \\, ` or $' }, 400);
      if (!/^\/mnt\/[^\/]+\/.+/.test(q.get('FOLDER') || '')) return reply({ error: 'Choose a folder inside a disk or pool: /mnt/<disk or pool>/<folder>' }, 400);
      var cfg = { NAME: name, ENABLED: q.get('ENABLED'), FOLDER: q.get('FOLDER'), SCHEDULE: q.get('SCHEDULE'), KEEP: q.get('KEEP') };
      if (q.get('NEW') === '1') { var id = name.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '') || 'item'; items.push({ id: id, cfg: cfg, problem: '' }); return reply({ ok: true, id: id }); }
      items.forEach(function (x) { if (x.id === q.get('ID')) x.cfg = cfg; });
      return reply({ ok: true, id: q.get('ID') });
    }
    if (a === 'delete-item') { items = items.filter(function (x) { return x.id !== q.get('ID'); }); return reply({ ok: true }); }
    if (a === 'clear-log') { log = ''; return reply({ ok: true }); }
    return reply({ error: 'unknown action' }, 400);
  };
})();
