(function () {
  var $ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };
  // Home: choosing a need changes the picture and the suggested trip. Without this script each choice is a link to the trip.
  var lens = document.querySelector('.lens');
  if (lens) $('.needs a').forEach(function (a) {
    a.setAttribute('role', 'button');
    var pick = function (ev) {
      if (ev.metaKey || ev.ctrlKey || ev.shiftKey) return;
      ev.preventDefault();
      if (a.hasAttribute('aria-current')) return;
      $('.needs a').forEach(function (b) { b.removeAttribute('aria-current'); b.setAttribute('aria-pressed', 'false'); });
      a.setAttribute('aria-current', 'true'); a.setAttribute('aria-pressed', 'true');
      var d = a.dataset, im = new Image();
      im.alt = d.alt; im.sizes = '(max-width:900px) 84vw, 520px';
      im.srcset = [400, 720, +d.w].map(function (w) { return '/img/' + d.img + '-' + w + '.webp ' + w + 'w'; }).join(', ');
      im.src = '/img/' + d.img + '-720.webp';
      document.querySelector('.hero .line').textContent = d.line;
      var r = document.querySelector('.ribbon'); r.textContent = d.trip; r.href = a.getAttribute('href');
      var show = function () { if (!a.hasAttribute('aria-current')) return; im.className = 'in'; lens.appendChild(im); setTimeout(function () { $('img', lens).slice(0, -1).forEach(function (x) { x.remove(); }); }, 750); };
      (im.decode ? im.decode() : Promise.resolve()).then(show, show);
    };
    a.setAttribute('aria-pressed', a.hasAttribute('aria-current') ? 'true' : 'false');
    a.addEventListener('click', pick);
    a.addEventListener('keydown', function (ev) { if (ev.key === ' ') pick(ev); });
  });
  // Filters on the itineraries and places pages
  $('.filter').forEach(function (f) {
    f.hidden = false;
    $('button', f).forEach(function (b) {
      b.addEventListener('click', function () {
        $('button', f).forEach(function (x) { x.setAttribute('aria-pressed', x === b); });
        if ('f' in b.dataset) $('.trips li').forEach(function (l) { l.hidden = !!b.dataset.f && l.dataset.need !== b.dataset.f; });
        else {
          $('[data-park]').forEach(function (l) { l.hidden = !!b.dataset.p && l.dataset.park.split('|').indexOf(b.dataset.p) < 0; });
          $('.catalogue section').forEach(function (s) { s.hidden = !s.querySelector('li:not([hidden])'); });
        }
      });
    });
  });
  // Enquiry form
  var form = document.querySelector('.form');
  if (form) {
    var want = new URLSearchParams(location.search).get('trip'), sel = form.elements.trip, start = form.elements.start;
    if (want && $('option', sel).some(function (o) { return o.value === want; })) sel.value = want;
    if (start) { var now = new Date(); start.min = new Date(now - now.getTimezoneOffset() * 6e4).toISOString().slice(0, 10); }
    var box = form.querySelector('.result'), btn = form.querySelector('button');
    // The whole form as plain words, for sending it another way if our server cannot be reached
    var words = function () {
      var out = [];
      $('input,select,textarea', form).forEach(function (x) {
        if (x.name === 'website' || x.type === 'hidden' || !x.value || (x.type === 'checkbox' && !x.checked)) return;
        if (x.type === 'checkbox') out.push(x.name === 'need' ? 'Needs: ' + x.value : x.labels[0].textContent.trim());
        else out.push(x.labels[0].textContent.trim() + ': ' + (x.options ? x.options[x.selectedIndex].text : x.value));
      });
      return out.join('\n');
    };
    form.addEventListener('submit', function (ev) {
      ev.preventDefault();
      var fd = new FormData(form), text = words(); fd.append('need_all', fd.getAll('need').join(', '));
      btn.disabled = true; box.textContent = 'Sending…';
      fetch(form.action, { method: 'POST', body: fd, headers: { Accept: 'application/json' } })
        .then(function (r) { return r.json(); })
        .then(function (j) {
          if (j.ok) { form.reset(); box.textContent = j.message; }
          else if (j.error) box.textContent = j.error; else throw 0;
        })
        .catch(function () {
          box.textContent = '';
          var p = document.createElement('p'); p.textContent = 'Your message was not sent, because this website could not reach our server. Your words are still in the form. You can send them another way:'; box.appendChild(p);
          var q = document.createElement('p'), add = function (t, h) { var a = document.createElement('a'); a.href = h; a.textContent = t; a.className = 'btn'; a.style.margin = '0 .6rem .6rem 0'; q.appendChild(a); return a; };
          if (form.dataset.wa) add('Send on WhatsApp', form.dataset.wa + '?text=' + encodeURIComponent(text));
          if (form.dataset.mail) add('Send by email', 'mailto:' + form.dataset.mail + '?subject=' + encodeURIComponent(form.dataset.subject) + '&body=' + encodeURIComponent(text));
          add('Copy my message', '#').addEventListener('click', function (e2) { e2.preventDefault(); var t = this; navigator.clipboard.writeText(text).then(function () { t.textContent = 'Copied'; }); });
          box.appendChild(q);
        })
        .then(function () { btn.disabled = false; });
    });
  }
})();
