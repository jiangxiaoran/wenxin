(function () {
  var state = null;
  var selectedId = null;
  var exchangeIdx = 0;
  var apis = [];
  var currentTab = 'suite';
  var lastManual = null;
  var lastBindManual = null;
  var bindApis = [];
  var currentBindApi = null;

  function $(id) { return document.getElementById(id); }

  function pretty(obj) {
    try { return JSON.stringify(obj, null, 2); }
    catch (e) { return String(obj); }
  }

  var currentEnv = 'local';
  var allowStress = true;

  function setBusy(busy) {
    $('btnRun').disabled = busy;
    $('btnCore').disabled = busy;
    $('btnStress').disabled = busy || !allowStress;
  }

  function renderEnvButtons(env) {
    currentEnv = env || 'local';
    var localBtn = $('btnEnvLocal');
    var testBtn = $('btnEnvTest');
    var prodBtn = $('btnEnvProd');
    if (localBtn) localBtn.classList.toggle('active', currentEnv === 'local');
    if (testBtn) testBtn.classList.toggle('active', currentEnv === 'test');
    if (prodBtn) prodBtn.classList.toggle('active', currentEnv === 'prod');
  }

  function switchEnv(env) {
    if (env === currentEnv) return;
    var confirmProd = false;
    if (env === 'prod') {
      confirmProd = window.confirm(
        '确认切到正式环境 www.wenxinkj.top？\n\n' +
        '业务参数仍是线上租户/小区/会员；\n' +
        '将改用生产 client 签名。\n' +
        '正式环境禁止压测。'
      );
      if (!confirmProd) return;
    }
    fetch('/api/env', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ env: env, confirm: confirmProd }),
    })
      .then(function (r) { return r.json().then(function (j) { return { ok: r.ok, j: j }; }); })
      .then(function (res) {
        if (!res.ok) {
          alert(res.j.error || '切换失败');
          return;
        }
        if (res.j.config) renderCfg(res.j.config);
        loadTemplates();
      })
      .catch(function (e) { alert('切换失败: ' + e.message); });
  }

  function switchTab(name) {
    currentTab = name;
    $('tabSuite').classList.toggle('active', name === 'suite');
    if ($('tabBind')) $('tabBind').classList.toggle('active', name === 'bind');
    $('tabManual').classList.toggle('active', name === 'manual');
    $('panelSuite').hidden = name !== 'suite';
    if ($('panelBind')) $('panelBind').hidden = name !== 'bind';
    $('panelManual').hidden = name !== 'manual';
    // 切到跳转/绑定：只加载默认参数，不发请求
    if (name === 'bind') loadBindTemplates();
  }

  function renderCfg(cfg) {
    if (!cfg) return;
    allowStress = cfg.allow_stress !== false && !cfg.is_production;
    renderEnvButtons(cfg.active_env || 'test');
    var box = $('cfgBox');
    box.classList.toggle('prod-warn', !!cfg.is_production);
    var bj = cfg.bind_jump || {};
    box.textContent = [
      '环境  ' + (cfg.active_env || '-') + ' · ' + (cfg.env_label || '') +
        (cfg.is_production ? ' ⚠ 正式' : ''),
      'Base  ' + (cfg.base_url || '-'),
      'Client ' + (cfg.client_id || '-') + ' / ' + (cfg.key_id || '-'),
      'Tenant ' + (cfg.tenant_id || '-'),
      '小区   ' + (cfg.community_mapped || '-') +
        (cfg.community_name ? '（' + cfg.community_name + '）' : ''),
      '会员   ' + (cfg.member_linked || '-'),
      '跳转   channel=' + (bj.channel_code || cfg.property_channel_code || '-') +
        ' mobile=' + (bj.owner_mobile || cfg.member_linked_mobile || '-'),
      '金额   ' + (cfg.amount || '-') + '  ·  config: ' + (cfg.config_file || '-'),
    ].join('\n');
    if ($('btnStress')) $('btnStress').disabled = !allowStress;
    if ($('bindHint') && bj) {
      var ob = bj.outbound || {};
      $('bindHint').textContent =
        'silentJump → ' + (cfg.base_url || '-') +
        ' · channel ' + (bj.channel_code || '-') +
        ' · 业主 ' + (bj.owner_mobile || '-') +
        ' · 出站 ' + (ob.base_url || '-') + (ob.bind_path || '') +
        (cfg.is_production ? ' · 正式默认禁跑' : '');
    }
  }

  function findCase(id) {
    if (!state || !state.cases) return null;
    for (var i = 0; i < state.cases.length; i++) {
      if (state.cases[i].id === id) return state.cases[i];
    }
    return null;
  }

  function fillCaseList(boxId, emptyText) {
    var box = $(boxId);
    if (!box) return;
    if (!state || !state.cases || !state.cases.length) {
      box.innerHTML = '<div class="empty">' + emptyText + '</div>';
      return;
    }
    var html = '';
    state.cases.forEach(function (c) {
      var active = c.id === selectedId ? ' active' : '';
      html += '<div class="case-item' + active + '" data-id="' + c.id + '">' +
        '<div class="id">' + c.id + '</div>' +
        '<div class="title" title="' + (c.title || '') + '">' + (c.title || '') + '</div>' +
        '<span class="badge ' + (c.status || 'PENDING') + '">' + (c.status || 'PENDING') + '</span>' +
        '</div>';
    });
    box.innerHTML = html;
    Array.prototype.forEach.call(box.querySelectorAll('.case-item'), function (el) {
      el.addEventListener('click', function () {
        selectedId = el.getAttribute('data-id');
        exchangeIdx = 0;
        fetch('/api/select', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ id: selectedId }),
        });
        renderList();
        renderDual();
        renderBindPanel();
      });
    });
  }

  function renderList() {
    fillCaseList('caseList', '点「跑功能用例」开始');
  }

  function chips(obj) {
    if (!obj) return '';
    return Object.keys(obj).map(function (k) {
      var v = obj[k];
      if (v !== null && typeof v === 'object') v = JSON.stringify(v);
      return '<span class="chip">' + k + '=' + v + '</span>';
    }).join('');
  }

  function fillDual(opts) {
    var prop = opts.property || {};
    var mall = opts.mall || {};
    var propFocusEl = $(opts.propFocusId);
    var mallFocusEl = $(opts.mallFocusId);
    var propBodyEl = $(opts.propBodyId);
    var mallBodyEl = $(opts.mallBodyId);
    var exMetaEl = $(opts.exMetaId);
    var mallMetaEl = $(opts.mallMetaId);

    exMetaEl.textContent = opts.exMeta || ((prop.method || '') + ' ' + (prop.path || '—'));
    mallMetaEl.textContent = opts.mallMeta || (
      'HTTP ' + (mall.http || 0) + ' · ' + (mall.code || '-') + ' · ' + (mall.latency_ms || 0) + 'ms'
    );

    propFocusEl.innerHTML = opts.propFocusHtml || (
      '<span class="chip">request_id=' + ((prop.headers || {})['X-Request-Id'] || '-') + '</span>' +
      '<span class="chip">nonce=' + String(((prop.headers || {})['X-Nonce'] || '')).slice(0, 10) + '…</span>'
    );
    var focus = mall.focus || {};
    var focusHtml = chips(focus);
    if (!focusHtml) {
      focusHtml = '<span class="chip">code=' + (mall.code || '-') + '</span>' +
        '<span class="chip">ok=' + mall.ok + '</span>';
    }
    mallFocusEl.innerHTML = (opts.mallFocusExtra || '') + focusHtml;

    propBodyEl.textContent = pretty({
      method: prop.method,
      url: prop.url,
      headers: prop.headers,
      body: prop.body,
      body_sha256: prop.body_sha256,
    });
    mallBodyEl.textContent = pretty({
      http: mall.http,
      code: mall.code,
      message: mall.message,
      latency_ms: mall.latency_ms,
      focus: mall.focus,
      data: mall.data,
      raw_preview: mall.raw,
    });
  }

  function renderDual() {
    var c = findCase(selectedId);
    if (!c) {
      $('propBody').textContent = '等待用例…';
      $('mallBody').textContent = '等待用例…';
      $('propFocus').innerHTML = '';
      $('mallFocus').innerHTML = '';
      $('exMeta').textContent = '—';
      $('mallMeta').textContent = '—';
      return;
    }
    var exs = c.exchanges || [];
    if (!exs.length) {
      $('propBody').textContent = c.status === 'SKIP'
        ? ('跳过: ' + (c.detail || ''))
        : ('本用例无 HTTP 调用\n' + (c.detail || ''));
      $('mallBody').textContent = c.detail || '—';
      $('propFocus').innerHTML = '';
      $('mallFocus').innerHTML = '<span class="chip">status=' + c.status + '</span>' +
        (c.ms != null ? '<span class="chip">case_ms=' + c.ms + '</span>' : '');
      $('exMeta').textContent = c.id + ' · ' + c.status;
      $('mallMeta').textContent = c.detail ? String(c.detail).slice(0, 80) : '—';
      return;
    }
    if (exchangeIdx >= exs.length) exchangeIdx = exs.length - 1;
    if (exchangeIdx < 0) exchangeIdx = 0;
    var ex = exs[exchangeIdx];
    var nav = '';
    if (exs.length > 1) {
      nav = '<span class="chip" id="exPrev" style="cursor:pointer">◀ 上一条</span>' +
        '<span class="chip" id="exNext" style="cursor:pointer">下一条 ▶</span>';
    }
    fillDual({
      property: ex.property || {},
      mall: ex.mall || {},
      propFocusId: 'propFocus',
      mallFocusId: 'mallFocus',
      propBodyId: 'propBody',
      mallBodyId: 'mallBody',
      exMetaId: 'exMeta',
      mallMetaId: 'mallMeta',
      exMeta: (exchangeIdx + 1) + '/' + exs.length + ' · ' +
        ((ex.property || {}).method || '') + ' ' + ((ex.property || {}).path || ''),
      propFocusHtml: nav +
        '<span class="chip">request_id=' + (((ex.property || {}).headers || {})['X-Request-Id'] || '-') + '</span>',
      mallFocusExtra: '<span class="chip">case=' + c.status + '</span>',
    });
    var prev = $('exPrev');
    var next = $('exNext');
    if (prev) prev.onclick = function () { exchangeIdx = Math.max(0, exchangeIdx - 1); renderDual(); };
    if (next) next.onclick = function () { exchangeIdx = Math.min(exs.length - 1, exchangeIdx + 1); renderDual(); };
  }

  function renderManualResult(item) {
    lastManual = item || lastManual || (state && state.manual);
    if (!lastManual) return;
    fillDual({
      property: lastManual.property || {},
      mall: lastManual.mall || {},
      propFocusId: 'manPropFocus',
      mallFocusId: 'manMallFocus',
      propBodyId: 'manPropBody',
      mallBodyId: 'manMallBody',
      exMetaId: 'manExMeta',
      mallMetaId: 'manMallMeta',
      mallFocusExtra: '<span class="chip">manual=' + (lastManual.id || '') + '</span>',
    });
  }

  function renderManualHist() {
    var box = $('manualHist');
    var hist = (state && state.manual_history) || [];
    if (!hist.length) {
      box.innerHTML = '<div class="ed-label">最近手工调用</div><div class="empty-sm">还没有</div>';
      return;
    }
    var html = '<div class="ed-label">最近手工调用</div>';
    hist.forEach(function (h) {
      html += '<button type="button" class="hit" data-id="' + h.id + '">' +
        (h.ok ? '✓' : '✗') + ' ' + h.method + ' ' +
        String(h.path || '').replace('/open-api/property/v1', '') +
        ' → ' + (h.code || h.http) + ' ' + (h.latency_ms || 0) + 'ms</button>';
    });
    box.innerHTML = html;
    Array.prototype.forEach.call(box.querySelectorAll('.hit'), function (el) {
      el.onclick = function () {
        var id = el.getAttribute('data-id');
        for (var i = 0; i < hist.length; i++) {
          if (hist[i].id === id) {
            lastManual = hist[i];
            renderManualResult(hist[i]);
            break;
          }
        }
      };
    });
  }

  function renderProgress() {
    var p = (state && state.progress) || {};
    var total = p.total || 0;
    var done = Math.min(total, (p.passed || 0) + (p.failed || 0) + (p.skipped || 0));
    if (state && state.phase === 'running' && p.current_id) {
      done = Math.max(done, p.index || 0);
    }
    var pct = total ? Math.round((done / total) * 100) : (
      state && state.phase === 'stress' && state.stress
        ? Math.round(((state.stress.done || 0) / (state.stress.total || 1)) * 100)
        : (state && state.phase === 'done' ? 100 : 0)
    );
    $('barFill').style.width = pct + '%';

    if (state && state.phase === 'stress' && state.stress) {
      $('progressLabel').textContent = '压测 ' + (state.stress.done || 0) + '/' + (state.stress.total || 0) +
        ' · mode=' + (state.stress.mode || '');
      $('scoreBoard').textContent = 'OK ' + (state.stress.ok || 0) + ' · FAIL ' + (state.stress.fail || 0);
    } else {
      var cur = p.current_id ? (p.current_id + ' ' + (p.current_title || '')) : '待命';
      if (state && state.phase === 'done') cur = '全部完成';
      if (state && state.phase === 'error') cur = '出错';
      $('progressLabel').textContent = cur;
      $('scoreBoard').textContent = 'PASS ' + (p.passed || 0) +
        ' · FAIL ' + (p.failed || 0) + ' · SKIP ' + (p.skipped || 0);
    }
  }

  function renderStress() {
    var box = $('stressBox');
    if (!state || !state.stress) {
      box.hidden = true;
      return;
    }
    box.hidden = false;
    var s = state.stress;
    $('stressOut').textContent = pretty(s.report || {
      mode: s.mode, workers: s.workers, done: s.done, total: s.total,
      ok: s.ok, fail: s.fail, codes: s.codes,
    });
  }

  function renderLog() {
    var logs = (state && state.log) || [];
    var html = logs.slice().reverse().map(function (l) {
      return '<li>' + (l.msg || '') + '</li>';
    }).join('');
    if ($('logList')) $('logList').innerHTML = html;
  }

  function applyBindTemplate(api) {
    if (!api || !$('bindBody')) return;
    currentBindApi = api;
    $('bindBody').value = pretty(api.body || {});
    $('bindPath').value = api.path_preview || '';
    if ($('bindTplHint')) $('bindTplHint').textContent = api.hint || api.label || '';
    if ($('bindBodyLabel')) {
      $('bindBodyLabel').textContent = api.kind === 'outbound_bind'
        ? 'POST Body（JSON，可改）'
        : 'silentJump 查询参数（JSON，可改；发送时可自动签）';
    }
  }

  function loadBindTemplates() {
    return fetch('/api/bind_templates')
      .then(function (r) { return r.json(); })
      .then(function (data) {
        bindApis = data.apis || [];
        var sel = $('bindApiSelect');
        if (!sel) return;
        var prev = sel.value;
        sel.innerHTML = bindApis.map(function (a) {
          return '<option value="' + a.id + '">' + a.label + '</option>';
        }).join('');
        if (prev) sel.value = prev;
        var cur = null;
        for (var i = 0; i < bindApis.length; i++) {
          if (bindApis[i].id === sel.value) { cur = bindApis[i]; break; }
        }
        if (!cur && bindApis[0]) cur = bindApis[0];
        applyBindTemplate(cur);
      })
      .catch(function () { /* ignore */ });
  }

  function renderBindResult(item) {
    if (!item) {
      if ($('propBodyBind')) $('propBodyBind').textContent = '编辑参数后点「发送」';
      if ($('mallBodyBind')) $('mallBodyBind').textContent = '等待发送…';
      return;
    }
    fillDual({
      property: item.property || {
        method: item.method,
        path: item.path,
        body: item.request_body,
        headers: item.sign_plain ? { sign_plain: item.sign_plain } : {},
      },
      mall: item.mall || {
        http: item.http,
        code: item.code,
        message: item.message,
        latency_ms: item.latency_ms,
        data: item.response,
        focus: item.focus,
        raw: pretty(item.response),
      },
      propFocusId: 'propFocusBind',
      mallFocusId: 'mallFocusBind',
      propBodyId: 'propBodyBind',
      mallBodyId: 'mallBodyBind',
      exMetaId: 'exMetaBind',
      mallMetaId: 'mallMetaBind',
      exMeta: (item.method || '') + ' ' + String(item.path || '').slice(0, 100),
      propFocusHtml: '<span class="chip">' + (item.kind || '') + '</span>' +
        (item.ok ? '<span class="chip">ok</span>' : '<span class="chip">fail</span>'),
      mallFocusExtra: '',
    });
  }

  function renderBindHist() {
    var box = $('bindHist');
    if (!box) return;
    var hist = (state && state.bind_manual_history) || [];
    if (!hist.length) {
      box.innerHTML = '<div class="ed-label">最近手工调用</div><div class="empty-sm">还没有</div>';
      return;
    }
    var html = '<div class="ed-label">最近手工调用</div>';
    hist.forEach(function (h) {
      html += '<button type="button" class="hit" data-id="' + h.id + '">' +
        (h.ok ? '✓' : '✗') + ' ' + (h.kind || '') +
        ' → ' + (h.code || h.http) + ' ' + (h.latency_ms || 0) + 'ms</button>';
    });
    box.innerHTML = html;
    Array.prototype.forEach.call(box.querySelectorAll('.hit'), function (el) {
      el.onclick = function () {
        var id = el.getAttribute('data-id');
        for (var i = 0; i < hist.length; i++) {
          if (hist[i].id === id) {
            lastBindManual = hist[i];
            renderBindResult(hist[i]);
            break;
          }
        }
      };
    });
  }

  function renderBindPanel() {
    if (!$('panelBind')) return;
    if (state && state.bind_manual && (!lastBindManual || lastBindManual.id !== state.bind_manual.id)) {
      lastBindManual = state.bind_manual;
    }
    if (lastBindManual) renderBindResult(lastBindManual);
    renderBindHist();
  }

  function sendBindManual() {
    var kind = ($('bindApiSelect') && $('bindApiSelect').value) || 'silent_jump';
    var raw = ($('bindBody') && $('bindBody').value || '').trim();
    var body = {};
    if (raw) {
      try { body = JSON.parse(raw); }
      catch (e) { alert('参数 JSON 解析失败: ' + e.message); return; }
    }
    var btn = $('btnBindSend');
    if (btn) { btn.disabled = true; btn.textContent = '发送中…'; }
    post('/api/bind_manual', {
      kind: kind,
      body: body,
      auto_sign: $('optBindAutoSign') ? !!$('optBindAutoSign').checked : true,
      bad_sign: $('optBindBadSign') ? !!$('optBindBadSign').checked : false,
    }).then(function (res) {
      if (btn) { btn.disabled = false; btn.textContent = '发送'; }
      if (!res.ok) {
        alert((res.body && res.body.error) || ('HTTP ' + res.status));
        return;
      }
      lastBindManual = res.body.result;
      renderBindResult(lastBindManual);
      poll();
    }).catch(function (e) {
      if (btn) { btn.disabled = false; btn.textContent = '发送'; }
      alert(String(e));
    });
  }

  var currentApi = null;

  function encodePathSeg(s) {
    return encodeURIComponent(String(s || '').trim());
  }

  function buildPathFromQueryFields(api) {
    if (!api) return '';
    var vals = {};
    var box = $('queryFieldsRow');
    if (box) {
      Array.prototype.forEach.call(box.querySelectorAll('input[data-qkey]'), function (inp) {
        vals[inp.getAttribute('data-qkey')] = inp.value;
      });
    }
    if (api.id === 'events_get') {
      var eid = (vals.event_id || '').trim();
      return '/open-api/property/v1/events/' + (eid ? encodePathSeg(eid) : '{event_id}');
    }
    if (api.id === 'link_status') {
      var mid = (vals.property_member_id || '').trim();
      var tid = (vals.property_tenant_id || '').trim();
      var p = '/open-api/property/v1/members/' + (mid ? encodePathSeg(mid) : '{property_member_id}') + '/link-status';
      if (tid) p += '?property_tenant_id=' + encodeURIComponent(tid);
      return p;
    }
    return api.path || '';
  }

  function renderQueryFields(api) {
    var wrap = $('queryFields');
    var row = $('queryFieldsRow');
    currentApi = api;
    var fields = (api && api.query_fields) ? api.query_fields : [];
    if (!fields.length) {
      wrap.hidden = true;
      row.innerHTML = '';
      return;
    }
    wrap.hidden = false;
    row.innerHTML = fields.map(function (f) {
      return '<label>' + (f.label || f.key) +
        '<input type="text" data-qkey="' + f.key + '" value="' + String(f.value || '').replace(/"/g, '&quot;') +
        '" placeholder="' + String(f.placeholder || '').replace(/"/g, '&quot;') + '" /></label>';
    }).join('');
    Array.prototype.forEach.call(row.querySelectorAll('input[data-qkey]'), function (inp) {
      inp.addEventListener('input', function () {
        $('manPath').value = buildPathFromQueryFields(currentApi);
      });
      inp.addEventListener('change', function () {
        $('manPath').value = buildPathFromQueryFields(currentApi);
      });
    });
    $('manPath').value = buildPathFromQueryFields(api);
  }

  function applyApiTemplate(api) {
    if (!api) return;
    $('manMethod').value = api.method || 'GET';
    $('tplHint').textContent = api.path_hint || api.label || '';
    if (api.body == null) {
      $('manBody').value = '';
    } else {
      $('manBody').value = pretty(api.body);
    }
    renderQueryFields(api);
    if (!(api.query_fields && api.query_fields.length)) {
      $('manPath').value = api.path || '';
    }
  }

  function loadTemplates() {
    return fetch('/api/templates')
      .then(function (r) { return r.json(); })
      .then(function (data) {
        if (data.config) renderCfg(data.config);
        apis = data.apis || [];
        var sel = $('apiSelect');
        var prev = sel.value;
        sel.innerHTML = apis.map(function (a) {
          return '<option value="' + a.id + '">' + a.label + '</option>';
        }).join('');
        if (prev) sel.value = prev;
        var cur = null;
        for (var i = 0; i < apis.length; i++) {
          if (apis[i].id === sel.value) { cur = apis[i]; break; }
        }
        if (!cur && apis[0]) cur = apis[0];
        applyApiTemplate(cur);
      });
  }

  function freshIdsInBody() {
    var raw = $('manBody').value.trim();
    if (!raw) return;
    try {
      var obj = JSON.parse(raw);
      if (obj.event_id) obj.event_id = 'evt_manual_' + Math.random().toString(16).slice(2, 10);
      if (obj.payment && obj.payment.property_order_id) {
        obj.payment.property_order_id = 'PAY_MANUAL_' + Math.random().toString(16).slice(2, 10);
        if (obj.event_type === 'PAYMENT_REVERSED') {
          obj.payment.reversal_of_order_id = obj.payment.property_order_id;
        }
      }
      $('manBody').value = pretty(obj);
    } catch (e) {
      alert('Body 不是合法 JSON，无法刷新 ID');
    }
  }

  function sendManual() {
    if (currentApi && currentApi.query_fields && currentApi.query_fields.length) {
      $('manPath').value = buildPathFromQueryFields(currentApi);
      if (currentApi.id === 'events_get') {
        var eidInp = document.querySelector('#queryFieldsRow input[data-qkey="event_id"]');
        if (!eidInp || !String(eidInp.value || '').trim()) {
          alert('请填写 event_id');
          return;
        }
      }
      if (currentApi.id === 'link_status') {
        var midInp = document.querySelector('#queryFieldsRow input[data-qkey="property_member_id"]');
        if (!midInp || !String(midInp.value || '').trim()) {
          alert('请填写 property_member_id');
          return;
        }
      }
    }
    var method = $('manMethod').value;
    var path = $('manPath').value.trim();
    var bodyRaw = $('manBody').value.trim();
    var body = null;
    if (bodyRaw) {
      try { body = JSON.parse(bodyRaw); }
      catch (e) { alert('Body JSON 解析失败: ' + e.message); return; }
    }
    $('btnSend').disabled = true;
    $('btnSend').textContent = '发送中…';
    post('/api/manual', {
      method: method,
      path: path,
      body: body,
      force_bad_sig: $('optBadSig').checked,
      force_expired_ts: $('optExpired').checked,
      force_nonce: ($('optNonce').value || '').trim() || null,
    }).then(function (res) {
      $('btnSend').disabled = false;
      $('btnSend').textContent = '发送';
      if (!res.ok) {
        alert((res.body && res.body.error) || ('HTTP ' + res.status));
        return;
      }
      lastManual = res.body.result;
      renderManualResult(lastManual);
      poll();
    }).catch(function (e) {
      $('btnSend').disabled = false;
      $('btnSend').textContent = '发送';
      alert(String(e));
    });
  }

  function renderAll() {
    if (!state) return;
    renderCfg(state.config_summary);
    var phase = state.phase || 'idle';
    var pill = $('phasePill');
    pill.textContent = phase;
    pill.className = 'phase ' + phase;
    setBusy(phase === 'running' || phase === 'stress');
    if (state.selected_id && !selectedId) selectedId = state.selected_id;
    if (!selectedId && state.cases && state.cases.length) {
      for (var i = state.cases.length - 1; i >= 0; i--) {
        if (state.cases[i].status && state.cases[i].status !== 'PENDING') {
          selectedId = state.cases[i].id;
          break;
        }
      }
    }
    renderProgress();
    renderList();
    renderDual();
    renderBindPanel();
    renderStress();
    renderLog();
    if (state.manual && (!lastManual || lastManual.id !== state.manual.id)) {
      lastManual = state.manual;
    }
    renderManualResult();
    renderManualHist();
  }

  function poll() {
    fetch('/api/state')
      .then(function (r) { return r.json(); })
      .then(function (s) {
        state = s;
        renderAll();
      })
      .catch(function () { /* ignore */ });
  }

  function post(url, body) {
    return fetch(url, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(body || {}),
    }).then(function (r) { return r.json().then(function (j) { return { ok: r.ok, status: r.status, body: j }; }); });
  }

  $('tabSuite').onclick = function () { switchTab('suite'); };
  if ($('tabBind')) $('tabBind').onclick = function () { switchTab('bind'); };
  $('tabManual').onclick = function () { switchTab('manual'); };
  if ($('btnEnvLocal')) $('btnEnvLocal').onclick = function () { switchEnv('local'); };
  if ($('btnEnvTest')) $('btnEnvTest').onclick = function () { switchEnv('test'); };
  if ($('btnEnvProd')) $('btnEnvProd').onclick = function () { switchEnv('prod'); };

  $('btnRun').onclick = function () {
    selectedId = null;
    exchangeIdx = 0;
    post('/api/run', {}).then(poll);
  };
  $('btnCore').onclick = function () {
    selectedId = null;
    exchangeIdx = 0;
    post('/api/run', { only: 'EX00,T01,T04,T05,T06,T07,T08,T09,T10,T11,T15,T16' }).then(poll);
  };
  $('btnStress').onclick = function () {
    post('/api/stress', {
      mode: $('stressMode').value,
      workers: Number($('stressWorkers').value || 10),
      requests: Number($('stressReqs').value || 50),
    }).then(poll);
  };
  $('btnReset').onclick = function () {
    selectedId = null;
    lastManual = null;
    lastBindManual = null;
    post('/api/reset', {}).then(poll);
  };

  if ($('bindApiSelect')) {
    $('bindApiSelect').onchange = function () {
      var id = $('bindApiSelect').value;
      for (var i = 0; i < bindApis.length; i++) {
        if (bindApis[i].id === id) { applyBindTemplate(bindApis[i]); break; }
      }
    };
  }
  if ($('btnBindReloadTpl')) $('btnBindReloadTpl').onclick = function () { loadBindTemplates(); };
  if ($('btnBindFreshSign')) {
    $('btnBindFreshSign').onclick = function () {
      // 仅清掉旧 sign/timestamp，发送时若勾选自动签会重签；outbound 换 mallMemberId
      var raw = ($('bindBody').value || '').trim();
      try {
        var obj = raw ? JSON.parse(raw) : {};
        var kind = $('bindApiSelect').value;
        if (kind === 'silent_jump') {
          delete obj.sign;
          delete obj.timestamp;
        } else {
          obj.mallMemberId = 'MANUAL_' + Math.random().toString(16).slice(2, 10);
        }
        $('bindBody').value = pretty(obj);
      } catch (e) {
        alert('参数不是合法 JSON');
      }
    };
  }
  if ($('btnBindSend')) $('btnBindSend').onclick = sendBindManual;

  $('apiSelect').onchange = function () {
    var id = $('apiSelect').value;
    for (var i = 0; i < apis.length; i++) {
      if (apis[i].id === id) { applyApiTemplate(apis[i]); break; }
    }
  };
  $('btnReloadTpl').onclick = function () { loadTemplates(); };
  $('btnFreshIds').onclick = freshIdsInBody;
  $('btnSend').onclick = sendManual;

  fetch('/api/config').then(function (r) { return r.json(); }).then(renderCfg);
  loadTemplates();
  poll();
  setInterval(poll, 800);
})();
