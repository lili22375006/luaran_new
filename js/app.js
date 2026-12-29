/* ============================================================
   Jelajah LiterNum — Main Application Controller
   3 Game Tematik: Balap Angka, Ular Tangga Teks, Harta Karun Kata
   Bonus kecepatan, combo, bantuan 50:50, langkah pengerjaan, 70% KKM
   ============================================================ */
(function () {
  'use strict';

  const {
    SUBJECTS, LEVELS, MATERI, MISSIONS,
    PASS_THRESHOLD, POINTS_PER_CORRECT, COMBO_BONUS, SPEED_BONUS, SPEED_LIMIT_SEC
  } = window.AppData;

  const Storage = window.AppStorage;
  const Sound = window.AppSound;
  const OPTION_LETTERS = ['A', 'B', 'C', 'D'];
  const GAUGE_CIRCUMFERENCE = 2 * Math.PI * 58;

  const state = {
    screen: 'login',
    session: null,
    materiFilter: 'all',
    currentMateriId: null,
    questionsPerLevel: 3, // 3 (Cepat, sesuai laporan) atau 5 (Lengkap)
    quiz: null,
    timerHandle: null,
    lastResult: null,
    confirmCallback: null
  };

  const DICE_FACES = ['⚀', '⚁', '⚂', '⚃', '⚄', '⚅'];

  /* -------------------- HELPERS -------------------- */
  function $(id) { return document.getElementById(id); }

  function escapeHtml(str) {
    return String(str == null ? '' : str)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#39;');
  }

  function getSubject(id) {
    return SUBJECTS.find((s) => s.id === id) || SUBJECTS[0];
  }

  function getLevelName(lvl) {
    const found = LEVELS.find((l) => l.id === Number(lvl));
    return found ? found.name : 'Level ' + lvl;
  }

  function formatDateTime(iso) {
    try {
      return new Intl.DateTimeFormat('id-ID', {
        day: '2-digit', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit'
      }).format(new Date(iso));
    } catch (e) {
      return iso;
    }
  }

  function formatDuration(sec) {
    const s = Math.max(1, Math.round(sec));
    if (s < 60) return s + ' dtk';
    return Math.floor(s / 60) + ' mnt ' + (s % 60) + ' dtk';
  }

  function shuffleArray(arr) {
    const copy = arr.slice();
    for (let i = copy.length - 1; i > 0; i--) {
      const j = Math.floor(Math.random() * (i + 1));
      const tmp = copy[i];
      copy[i] = copy[j];
      copy[j] = tmp;
    }
    return copy;
  }

  function showToast(msg, type) {
    const el = document.createElement('div');
    el.className = 'toast' + (type ? ' toast-' + type : '');
    el.textContent = msg;
    $('toast-container').appendChild(el);
    setTimeout(() => {
      el.style.opacity = '0';
      el.style.transform = 'translateY(6px)';
      el.style.transition = 'all 180ms ease';
      setTimeout(() => el.remove(), 200);
    }, 2800);
  }

  function openConfirm(title, message, okLabel, onConfirm) {
    $('confirm-modal-title').textContent = title;
    $('confirm-modal-message').textContent = message;
    $('confirm-ok-btn').textContent = okLabel || 'Ya';
    state.confirmCallback = onConfirm;
    $('confirm-modal').classList.remove('hidden');
  }

  function closeConfirm() {
    $('confirm-modal').classList.add('hidden');
    state.confirmCallback = null;
  }

  function computeTotalPoints(data) {
    return data.scores.reduce((sum, s) => sum + (Number(s.points) || 0), 0) + (Number(data.bonusPoints) || 0);
  }

  function countPassedLevels(data) {
    let total = 0;
    SUBJECTS.forEach((sub) => {
      LEVELS.forEach((lvl) => {
        if (data.scores.some((s) => !s.isMixed && s.subject === sub.id && s.level === lvl.id && s.passed)) {
          total++;
        }
      });
    });
    return total;
  }

  function computeMissionStats(data) {
    const passedGames = data.scores.filter((s) => s.passed && !s.isMixed).length;
    const mixedGames = data.scores.filter((s) => s.isMixed).length;
    const subjectsPlayed = new Set(data.scores.filter((s) => !s.isMixed).map((s) => s.subject)).size;
    return {
      totalGames: data.scores.length,
      passedGames,
      mixedGames,
      readMateriCount: data.readMateri.length,
      customQuestionsCount: Storage.getCustomQuestionsCount(),
      subjectsPlayedCount: subjectsPlayed
    };
  }

  /* -------------------- TIMER -------------------- */
  function stopQuestionTimer() {
    if (state.timerHandle) {
      clearInterval(state.timerHandle);
      state.timerHandle = null;
    }
  }

  function startQuestionTimer() {
    stopQuestionTimer();
    const qStart = Date.now();
    state.quiz.questionStartedAt = qStart;
    $('quiz-timer-chip').textContent = '0 dtk';
    state.timerHandle = setInterval(() => {
      if (!state.quiz || state.quiz.answeredCurrent) return;
      const elapsed = Math.floor((Date.now() - qStart) / 1000);
      $('quiz-timer-chip').textContent = elapsed + ' dtk';
    }, 500);
  }

  /* -------------------- CONFETTI -------------------- */
  function launchConfetti() {
    const canvas = $('confetti-canvas');
    const ctx = canvas.getContext('2d');
    const dpr = window.devicePixelRatio || 1;
    const w = window.innerWidth;
    const h = window.innerHeight;
    canvas.width = w * dpr;
    canvas.height = h * dpr;
    ctx.setTransform(dpr, 0, 0, dpr, 0, 0);

    const colors = ['#38bdf8', '#22c55e', '#facc15', '#fb7185', '#a78bfa'];
    const particles = Array.from({ length: 100 }, (_, i) => ({
      x: Math.random() * w,
      y: -20 - Math.random() * 140,
      vx: (Math.random() - 0.5) * 4,
      vy: 2.5 + Math.random() * 3.8,
      size: 5 + Math.random() * 6,
      rot: Math.random() * Math.PI * 2,
      vrot: (Math.random() - 0.5) * 0.2,
      color: colors[i % colors.length]
    }));

    let frame = 0;
    function tick() {
      ctx.clearRect(0, 0, w, h);
      let alive = false;
      particles.forEach((p) => {
        p.x += p.vx; p.y += p.vy; p.vy += 0.08; p.rot += p.vrot;
        if (p.y < h + 30 && frame < 180) {
          alive = true;
          ctx.save();
          ctx.translate(p.x, p.y);
          ctx.rotate(p.rot);
          ctx.globalAlpha = Math.max(0, 1 - Math.max(0, frame - 120) / 60);
          ctx.fillStyle = p.color;
          ctx.fillRect(-p.size / 2, -p.size / 2, p.size, p.size * 0.6);
          ctx.restore();
        }
      });
      frame++;
      if (alive) requestAnimationFrame(tick);
      else ctx.clearRect(0, 0, w, h);
    }
    requestAnimationFrame(tick);
  }

  /* -------------------- NAVIGATION -------------------- */
  function updateSoundIcons() {
    const on = Storage.isSoundEnabled();
    $('sound-icon-on').classList.toggle('hidden', !on);
    $('sound-icon-off').classList.toggle('hidden', on);
  }

  function updateHeader() {
    $('app-header').classList.toggle('hidden', state.screen === 'login');
    document.querySelectorAll('.nav-pill[data-nav]').forEach((btn) => {
      const target = btn.dataset.nav;
      const isCurrent = state.screen === target ||
        (state.screen === 'quiz' && target === (state.quiz && state.quiz.isMixed ? 'misi' : 'menu'));
      btn.classList.toggle('active', isCurrent);
    });
  }

  function navigate(screenName) {
    if (screenName !== 'quiz') stopQuestionTimer();
    if (screenName !== 'login' && !state.session) screenName = 'login';

    state.screen = screenName;
    document.querySelectorAll('.screen').forEach((s) => {
      s.classList.toggle('active', s.id === 'screen-' + screenName);
    });

    updateHeader();
    window.scrollTo({ top: 0, behavior: 'instant' in window ? 'instant' : 'auto' });

    if (screenName === 'login') renderLoginScreen();
    else if (screenName === 'menu') renderMenuScreen();
    else if (screenName === 'materi') renderMateriScreen();
    else if (screenName === 'skor') renderSkorScreen();
    else if (screenName === 'bank-soal') renderBankSoalScreen();
    else if (screenName === 'misi') renderMisiScreen();
  }

  function handleLogout() {
    openConfirm(
      'Keluar dari Jelajah LiterNum?',
      'Skor dan progres level Anda tersimpan otomatis di perangkat ini.',
      'Keluar',
      () => {
        Storage.logout();
        state.session = null;
        state.quiz = null;
        closeConfirm();
        navigate('login');
      }
    );
  }

  /* -------------------- 1. LOGIN SCREEN -------------------- */
  function renderLoginScreen() {
    $('error-teacher-name').textContent = '';
    $('error-teacher-school').textContent = '';
    $('input-teacher-name').classList.remove('invalid');
    $('input-teacher-school').classList.remove('invalid');

    const profiles = Storage.getRecentProfiles();
    const wrap = $('recent-profiles');
    const list = $('recent-profiles-list');
    if (profiles.length > 0) {
      wrap.classList.remove('hidden');
      list.innerHTML = profiles.map((p) => (
        `<button type="button" class="recent-chip" data-name="${escapeHtml(p.name)}" data-school="${escapeHtml(p.school)}">` +
        `${escapeHtml(p.name)} · ${escapeHtml(p.school)}</button>`
      )).join('');
      list.querySelectorAll('.recent-chip').forEach((chip) => {
        chip.addEventListener('click', () => {
          $('input-teacher-name').value = chip.dataset.name;
          $('input-teacher-school').value = chip.dataset.school;
          Sound.click();
        });
      });
    } else {
      wrap.classList.add('hidden');
    }
  }

  function handleLoginSubmit(e) {
    e.preventDefault();
    const nameInput = $('input-teacher-name');
    const schoolInput = $('input-teacher-school');
    const name = nameInput.value.trim();
    const school = schoolInput.value.trim();
    let valid = true;

    if (name.length < 2) {
      $('error-teacher-name').textContent = 'Mohon masukkan nama guru.';
      nameInput.classList.add('invalid');
      valid = false;
    } else {
      $('error-teacher-name').textContent = '';
      nameInput.classList.remove('invalid');
    }

    if (school.length < 3) {
      $('error-teacher-school').textContent = 'Mohon masukkan asal sekolah.';
      schoolInput.classList.add('invalid');
      valid = false;
    } else {
      $('error-teacher-school').textContent = '';
      schoolInput.classList.remove('invalid');
    }

    if (!valid) { Sound.wrong(); return; }

    state.session = Storage.login(name, school);
    Sound.correct();
    showToast('Selamat datang, ' + state.session.name + '!', 'success');
    navigate('menu');
  }

  /* -------------------- 2. MENU UTAMA (EXACT MATCH SCREENSHOT 2) -------------------- */
  function renderMenuScreen() {
    const data = Storage.getProfileData(state.session.id);
    const passedTotal = countPassedLevels(data);
    const totalLevels = SUBJECTS.length * LEVELS.length; // 9
    const pct = Math.round((passedTotal / totalLevels) * 100);

    $('menu-teacher-name').textContent = state.session.name;
    $('menu-teacher-school').textContent = state.session.school;
    $('menu-levels-summary').textContent = `${passedTotal} dari ${totalLevels} level sudah ditaklukkan`;
    $('menu-total-points').textContent = computeTotalPoints(data);
    $('menu-progress-fill').style.width = pct + '%';

    // Sync session question mode toggle
    document.querySelectorAll('.mode-btn[data-qpl]').forEach((btn) => {
      btn.classList.toggle('active', Number(btn.dataset.qpl) === state.questionsPerLevel);
    });
    const minCorrect = Math.ceil((PASS_THRESHOLD / 100) * state.questionsPerLevel);
    $('hero-mode-hint').textContent = `Syarat lulus: min. ${minCorrect}/${state.questionsPerLevel} benar (≥70%)`;

    const grid = $('menu-games-grid');
    grid.innerHTML = SUBJECTS.map((sub) => {
      const unlockedMax = data.unlockedLevels[sub.id] || 1;
      const rows = LEVELS.map((lvl) => {
        const isUnlocked = lvl.id <= unlockedMax;
        const attempts = data.scores.filter((s) => !s.isMixed && s.subject === sub.id && s.level === lvl.id);
        const best = attempts.length > 0 ? Math.max(...attempts.map((a) => a.pct)) : null;
        const isPassed = attempts.some((a) => a.passed);

        let label = `${lvl.name} · Terkunci`;
        let cls = 'level-row-btn';
        if (isUnlocked) {
          if (isPassed) {
            label = `${lvl.name} · ${best}% ✓`;
            cls += ' is-passed';
          } else if (best !== null) {
            label = `${lvl.name} · ${best}%`;
            cls += ' is-failed';
          } else {
            label = `${lvl.name} · Mainkan`;
          }
        }

        return `<button type="button" class="${cls}" data-play-sub="${sub.id}" data-play-lvl="${lvl.id}" ${!isUnlocked ? 'disabled' : ''}>${escapeHtml(label)}</button>`;
      }).join('');

      return `
        <article class="game-card">
          <div class="game-card-head ${sub.headClass}">
            <div class="game-icon-box" aria-hidden="true">${sub.emoji}</div>
            <div>
              <h3>${escapeHtml(sub.gameName)}</h3>
              <span>${escapeHtml(sub.name)}</span>
            </div>
          </div>
          <div class="game-card-body">${rows}</div>
        </article>`;
    }).join('');

    grid.querySelectorAll('[data-play-sub]').forEach((btn) => {
      btn.addEventListener('click', () => {
        startQuiz(btn.dataset.playSub, Number(btn.dataset.playLvl), false);
      });
    });
  }

  /* -------------------- 3. MATERI -------------------- */
  function renderMateriScreen() {
    const data = Storage.getProfileData(state.session.id);
    $('materi-progress-chip').textContent = `${data.readMateri.length} / ${MATERI.length} Dibaca`;

    const tabs = $('materi-subject-tabs');
    tabs.innerHTML = `<button type="button" class="tab-btn ${state.materiFilter === 'all' ? 'active' : ''}" data-sub="all">Semua</button>` +
      SUBJECTS.map((s) => `<button type="button" class="tab-btn ${state.materiFilter === s.id ? 'active' : ''}" data-sub="${s.id}">${s.emoji} ${escapeHtml(s.name)}</button>`).join('');

    tabs.querySelectorAll('.tab-btn').forEach((btn) => {
      btn.addEventListener('click', () => {
        state.materiFilter = btn.dataset.sub;
        Sound.click();
        renderMateriScreen();
      });
    });

    const filtered = state.materiFilter === 'all' ? MATERI : MATERI.filter((m) => m.subject === state.materiFilter);
    $('materi-list').innerHTML = filtered.map((m) => {
      const sub = getSubject(m.subject);
      const isRead = data.readMateri.includes(m.id);
      return `
        <article class="materi-card ${isRead ? 'read' : ''}">
          <div class="materi-card-top">
            <span class="badge-pill" style="background:${sub.bg};color:#fff">${sub.emoji} ${escapeHtml(sub.name)}</span>
            <span class="badge-pill ${isRead ? 'badge-green' : 'badge-outline'}">${isRead ? '✓ Dibaca' : getLevelName(m.level)}</span>
          </div>
          <h4>${escapeHtml(m.title)}</h4>
          <p>${escapeHtml(m.summary)}</p>
          <div class="materi-card-foot">
            <button type="button" class="btn btn-outline btn-sm" data-open-materi="${m.id}">Baca</button>
            <button type="button" class="btn btn-primary btn-sm" data-practice-sub="${m.subject}" data-practice-lvl="${m.level}">Latihan →</button>
          </div>
        </article>`;
    }).join('');

    $('materi-list').querySelectorAll('[data-open-materi]').forEach((b) => {
      b.addEventListener('click', () => openMateriModal(b.dataset.openMateri));
    });
    $('materi-list').querySelectorAll('[data-practice-sub]').forEach((b) => {
      b.addEventListener('click', () => {
        const subId = b.dataset.practiceSub;
        const lvl = Number(b.dataset.practiceLvl);
        const maxU = data.unlockedLevels[subId] || 1;
        if (lvl <= maxU) startQuiz(subId, lvl, false);
        else {
          showToast('Selesaikan level sebelumnya dulu untuk membuka level ' + getLevelName(lvl) + '.', 'amber');
          navigate('menu');
        }
      });
    });
  }

  function openMateriModal(id) {
    const m = MATERI.find((x) => x.id === id);
    if (!m) return;
    state.currentMateriId = id;
    const sub = getSubject(m.subject);
    const data = Storage.getProfileData(state.session.id);
    const isRead = data.readMateri.includes(id);

    $('materi-modal-subject').textContent = `${sub.emoji} ${sub.name} · ${getLevelName(m.level)}`;
    $('materi-modal-title').textContent = m.title;
    $('materi-modal-body').innerHTML = `
      <p style="margin-top:0;color:var(--text-muted)">${escapeHtml(m.summary)}</p>
      <div class="materi-detail-box">
        <h5>Poin Kunci</h5>
        <ul>${m.points.map((pt) => `<li>${escapeHtml(pt)}</li>`).join('')}</ul>
      </div>
      <div class="materi-example-box"><strong>${escapeHtml(m.example)}</strong></div>`;
    $('btn-materi-mark-read').textContent = isRead ? '✓ Sudah Dibaca (Batal)' : 'Tandai Sudah Dibaca';
    $('materi-modal').classList.remove('hidden');
  }

  /* -------------------- 4. SKOR -------------------- */
  function renderSkorScreen() {
    const data = Storage.getProfileData(state.session.id);
    const scores = data.scores;
    const avg = scores.length ? Math.round(scores.reduce((s, x) => s + x.pct, 0) / scores.length) : 0;

    $('skor-teacher-label').textContent = `${state.session.name} (${state.session.school})`;
    $('skor-unlocked-levels').textContent = `${countPassedLevels(data)} / 9`;
    $('skor-total-games').textContent = scores.length;
    $('skor-avg-pct').textContent = avg + '%';
    $('skor-total-points').textContent = computeTotalPoints(data);

    $('skor-chart').innerHTML = SUBJECTS.map((sub) => {
      const subScores = scores.filter((s) => !s.isMixed && s.subject === sub.id);
      const best = subScores.length ? Math.max(...subScores.map((s) => s.pct)) : 0;
      return `
        <div class="bar-row">
          <span class="bar-label">${sub.emoji} ${escapeHtml(sub.gameName)}</span>
          <div class="bar-track">
            <div class="bar-fill" style="width:${best}%;background:${best >= PASS_THRESHOLD ? '#22c55e' : sub.color}"></div>
            <div class="bar-kkm"></div>
          </div>
          <span class="bar-val">${best}%</span>
        </div>`;
    }).join('');

    const subFilter = $('skor-filter-subject');
    if (subFilter.options.length === 1) {
      SUBJECTS.forEach((s) => {
        const opt = document.createElement('option');
        opt.value = s.id;
        opt.textContent = s.name;
        subFilter.appendChild(opt);
      });
      const mixedOpt = document.createElement('option');
      mixedOpt.value = 'mixed';
      mixedOpt.textContent = 'Misi Gabungan';
      subFilter.appendChild(mixedOpt);
    }

    renderSkorTable();
  }

  function renderSkorTable() {
    const data = Storage.getProfileData(state.session.id);
    const subF = $('skor-filter-subject').value;
    const statusF = $('skor-filter-status').value;

    const rows = data.scores.filter((item) => {
      if (subF === 'mixed' && !item.isMixed) return false;
      if (subF !== 'all' && subF !== 'mixed' && (item.isMixed || item.subject !== subF)) return false;
      if (statusF === 'passed' && !item.passed) return false;
      if (statusF === 'failed' && item.passed) return false;
      return true;
    });

    const body = $('skor-history-body');
    const empty = $('skor-empty');
    if (rows.length === 0) {
      body.innerHTML = '';
      empty.classList.remove('hidden');
      return;
    }

    empty.classList.add('hidden');
    body.innerHTML = rows.map((item) => {
      const label = item.isMixed
        ? '🎯 Misi Gabungan'
        : `${getSubject(item.subject).emoji} ${getSubject(item.subject).gameName} · ${getLevelName(item.level)}`;
      return `
        <tr>
          <td>${escapeHtml(formatDateTime(item.date))}</td>
          <td><strong>${escapeHtml(label)}</strong></td>
          <td>${item.correct} / ${item.total}</td>
          <td><strong>${item.pct}%</strong></td>
          <td>+${item.points}</td>
          <td><span class="badge-pill ${item.passed ? 'badge-green' : 'badge-red'}">${item.passed ? 'Lulus' : 'Belum Lulus'}</span></td>
        </tr>`;
    }).join('');
  }

  function exportScoresCsv() {
    const data = Storage.getProfileData(state.session.id);
    if (data.scores.length === 0) {
      showToast('Belum ada skor untuk diekspor.', 'amber');
      return;
    }
    const header = ['Waktu', 'Nama Guru', 'Asal Sekolah', 'Permainan', 'Level', 'Benar', 'Total', 'Nilai (%)', 'Poin', 'Status'];
    const lines = data.scores.map((s) => [
      formatDateTime(s.date),
      state.session.name,
      state.session.school,
      s.isMixed ? 'Misi Gabungan' : getSubject(s.subject).gameName,
      s.isMixed ? 'Campuran' : getLevelName(s.level),
      s.correct, s.total, s.pct, s.points,
      s.passed ? 'Lulus' : 'Belum Lulus'
    ].map((v) => `"${String(v).replace(/"/g, '""')}"`).join(','));
    const csv = '\uFEFF' + [header.join(','), ...lines].join('\r\n');
    const url = URL.createObjectURL(new Blob([csv], { type: 'text/csv;charset=utf-8;' }));
    const a = document.createElement('a');
    a.href = url;
    a.download = 'skor-jelajah-liternum.csv';
    document.body.appendChild(a);
    a.click();
    a.remove();
    URL.revokeObjectURL(url);
    showToast('File CSV berhasil diunduh!', 'success');
  }

  /* -------------------- 5. BANK SOAL -------------------- */
  function populateSubjectSelect(el, includeAll) {
    const prev = el.value;
    el.innerHTML = (includeAll ? '<option value="all">Semua Mapel</option>' : '') +
      SUBJECTS.map((s) => `<option value="${s.id}">${escapeHtml(s.name)} (${escapeHtml(s.gameName)})</option>`).join('');
    if (prev && [...el.options].some((o) => o.value === prev)) el.value = prev;
  }

  function renderBankSoalScreen() {
    populateSubjectSelect($('bank-filter-subject'), true);
    populateSubjectSelect($('q-subject'), false);

    const search = $('bank-search').value.trim().toLowerCase();
    const subF = $('bank-filter-subject').value;
    const lvlF = $('bank-filter-level').value;

    const all = Storage.getAllQuestions();
    const filtered = all.filter((q) => {
      if (subF !== 'all' && q.subject !== subF) return false;
      if (lvlF !== 'all' && String(q.level) !== lvlF) return false;
      if (search) {
        const hay = (q.question + ' ' + q.topic + ' ' + q.options.join(' ') + ' ' + q.steps.join(' ')).toLowerCase();
        if (!hay.includes(search)) return false;
      }
      return true;
    });

    $('bank-count-label').textContent = `Menampilkan ${filtered.length} dari ${all.length} soal`;
    const list = $('bank-list');
    if (filtered.length === 0) {
      list.innerHTML = `<div class="card empty-state"><p>Tidak ada soal yang cocok dengan pencarian.</p></div>`;
      return;
    }

    list.innerHTML = filtered.map((q) => {
      const sub = getSubject(q.subject);
      return `
        <article class="bank-item">
          <div class="bank-item-head">
            <div class="bank-item-badges">
              <span class="badge-pill" style="background:${sub.bg};color:#fff">${sub.emoji} ${escapeHtml(sub.name)}</span>
              <span class="badge-pill badge-outline">${getLevelName(q.level)}</span>
              <span class="badge-pill badge-outline">${escapeHtml(q.topic || 'Umum')}</span>
              ${q.isCustom ? '<span class="badge-pill badge-amber">Tambahan Guru</span>' : ''}
            </div>
            <div class="bank-item-actions">
              <button type="button" class="btn btn-outline btn-sm" data-edit-q="${escapeHtml(q.id)}">Edit</button>
              <button type="button" class="btn btn-danger-ghost btn-sm" data-del-q="${escapeHtml(q.id)}">Hapus</button>
            </div>
          </div>
          <p class="bank-q">${escapeHtml(q.question)}</p>
          <div class="bank-opts">
            ${q.options.map((opt, idx) => `<div class="bank-opt ${idx === q.correctIndex ? 'correct' : ''}"><strong>${OPTION_LETTERS[idx]}.</strong> ${escapeHtml(opt)}${idx === q.correctIndex ? ' ✓' : ''}</div>`).join('')}
          </div>
          <div class="bank-steps">
            <strong>Cara pengerjaan:</strong>
            <ol>${q.steps.map((st) => `<li>${escapeHtml(st)}</li>`).join('')}</ol>
          </div>
        </article>`;
    }).join('');

    list.querySelectorAll('[data-edit-q]').forEach((b) => {
      b.addEventListener('click', () => openQuestionModal(b.dataset.editQ));
    });
    list.querySelectorAll('[data-del-q]').forEach((b) => {
      b.addEventListener('click', () => {
        openConfirm('Hapus Soal?', 'Soal ini akan dihapus dari daftar permainan.', 'Hapus', () => {
          Storage.deleteQuestion(b.dataset.delQ);
          closeConfirm();
          renderBankSoalScreen();
          showToast('Soal dihapus.');
        });
      });
    });
  }

  function openQuestionModal(editId) {
    populateSubjectSelect($('q-subject'), false);
    $('question-form').reset();
    $('q-edit-id').value = editId || '';
    if (editId) {
      const q = Storage.getAllQuestions().find((x) => x.id === editId);
      if (!q) return;
      $('question-modal-title').textContent = 'Edit Soal';
      $('q-subject').value = q.subject;
      $('q-level').value = String(q.level);
      $('q-topic').value = q.topic || '';
      $('q-text').value = q.question;
      $('q-opt-0').value = q.options[0] || '';
      $('q-opt-1').value = q.options[1] || '';
      $('q-opt-2').value = q.options[2] || '';
      $('q-opt-3').value = q.options[3] || '';
      $('q-correct').value = String(q.correctIndex);
      $('q-steps').value = q.steps.join('\n');
    } else {
      $('question-modal-title').textContent = 'Tambah Soal Baru';
    }
    $('question-modal').classList.remove('hidden');
  }

  function handleQuestionSubmit(e) {
    e.preventDefault();
    const steps = $('q-steps').value.split('\n').map((s) => s.trim()).filter(Boolean);
    if (steps.length === 0) {
      showToast('Isi minimal 1 langkah cara pengerjaan.', 'error');
      return;
    }
    const payload = {
      id: $('q-edit-id').value || null,
      subject: $('q-subject').value,
      level: Number($('q-level').value),
      topic: $('q-topic').value.trim() || 'Umum',
      question: $('q-text').value.trim(),
      options: [0, 1, 2, 3].map((i) => $('q-opt-' + i).value.trim()),
      correctIndex: Number($('q-correct').value),
      steps
    };
    if (!payload.question || payload.options.some((o) => !o)) {
      showToast('Lengkapi pertanyaan dan seluruh pilihan jawaban.', 'error');
      return;
    }
    Storage.saveQuestion(payload);
    $('question-modal').classList.add('hidden');
    Sound.correct();
    showToast(payload.id ? 'Soal diperbarui!' : 'Soal ditambahkan ke Bank Soal!', 'success');
    renderBankSoalScreen();
  }

  /* -------------------- 6. MISI GABUNGAN -------------------- */
  function renderMisiScreen() {
    const data = Storage.getProfileData(state.session.id);
    const stats = computeMissionStats(data);
    $('misi-points-chip').textContent = `${data.bonusPoints} Bonus Poin`;

    $('mission-list').innerHTML = MISSIONS.map((m) => {
      const current = Math.min(m.target, stats[m.metric] || 0);
      const pct = Math.round((current / m.target) * 100);
      const claimed = data.claimedMissions.includes(m.id);
      const claimable = current >= m.target && !claimed;

      return `
        <article class="mission-card ${claimed ? 'claimed' : claimable ? 'claimable' : ''}">
          <div class="mission-top">
            <div>
              <h4>${escapeHtml(m.title)}</h4>
              <p>${escapeHtml(m.desc)}</p>
            </div>
            <span class="mission-reward">+${m.reward}</span>
          </div>
          <div class="progress-bar"><div class="progress-fill" style="width:${pct}%"></div></div>
          <div class="mission-foot">
            <span>Progres: ${current} / ${m.target}</span>
            ${claimed
              ? '<span class="badge-pill badge-green">✓ Diklaim</span>'
              : claimable
                ? `<button type="button" class="btn btn-primary btn-sm" data-claim="${m.id}" data-reward="${m.reward}">Klaim +${m.reward}</button>`
                : `<span>${pct}%</span>`}
          </div>
        </article>`;
    }).join('');

    $('mission-list').querySelectorAll('[data-claim]').forEach((btn) => {
      btn.addEventListener('click', () => {
        if (Storage.claimMission(state.session.id, btn.dataset.claim, Number(btn.dataset.reward))) {
          Sound.claim();
          showToast(`Bonus +${btn.dataset.reward} poin diklaim!`, 'success');
          renderMisiScreen();
        }
      });
    });
  }

  function startMixedMission() {
    const all = Storage.getAllQuestions();
    const picked = [];
    SUBJECTS.forEach((sub) => {
      const pool = shuffleArray(all.filter((q) => q.subject === sub.id));
      picked.push(...pool.slice(0, 2));
    });
    if (picked.length === 0) {
      showToast('Belum ada soal tersedia.', 'error');
      return;
    }
    state.quiz = {
      isMixed: true,
      subject: 'mixed',
      level: 0,
      questions: shuffleArray(picked),
      index: 0,
      position: 0,
      maxPosition: picked.length,
      points: 0,
      combo: 0,
      bestCombo: 0,
      lifelinesLeft: 1,
      eliminatedIndices: [],
      answers: [],
      startedAt: Date.now(),
      questionStartedAt: Date.now(),
      answeredCurrent: false
    };
    Sound.click();
    navigate('quiz');
    renderQuizQuestion();
  }

  /* -------------------- 7. GAME ENGINE & 3 THEMED ARENAS -------------------- */
  function startQuiz(subjectId, levelId, isMixed) {
    const pool = Storage.getAllQuestions().filter((q) => q.subject === subjectId && q.level === Number(levelId));
    if (pool.length === 0) {
      showToast('Belum ada soal pada level ini. Tambahkan di Bank soal.', 'error');
      return;
    }
    const questions = shuffleArray(pool).slice(0, state.questionsPerLevel);
    state.quiz = {
      isMixed: !!isMixed,
      subject: subjectId,
      level: Number(levelId),
      questions,
      index: 0,
      position: 0, // For car/ship/snake-board movement
      maxPosition: questions.length,
      diceValue: 1,
      lastMoveText: '',
      points: 0,
      combo: 0,
      bestCombo: 0,
      lifelinesLeft: 1, // Report: 1 bantuan penghapus pilihan salah
      eliminatedIndices: [],
      answers: [],
      startedAt: Date.now(),
      questionStartedAt: Date.now(),
      answeredCurrent: false
    };
    Sound.click();
    navigate('quiz');
    renderQuizQuestion();
  }

  function renderGameArena() {
    const quiz = state.quiz;
    const arena = $('game-arena');
    const ratio = quiz.maxPosition > 0 ? Math.min(1, Math.max(0, quiz.position / quiz.maxPosition)) : 0;

    if (quiz.isMixed) {
      const pct = Math.round(((quiz.index) / quiz.questions.length) * 100);
      arena.innerHTML = `
        <div class="arena-title-row">
          <span>🎯 Ekspedisi Misi Gabungan (3 Mapel)</span>
          <span>Posisi: ${quiz.position} / ${quiz.maxPosition} langkah</span>
        </div>
        <div class="progress-bar"><div class="progress-fill" style="width:${Math.max(pct, Math.round(ratio * 100))}%"></div></div>`;
      return;
    }

    if (quiz.subject === 'matematika') {
      // BALAP ANGKA: Jawaban benar memajukan mobil menuju garis finis
      const leftPct = 3 + ratio * 81;
      arena.innerHTML = `
        <div class="arena-title-row">
          <span>🏎️ Balap Angka — Maju menuju garis finis!</span>
          <span>Jarak: ${quiz.position} / ${quiz.maxPosition} pos</span>
        </div>
        <div class="race-track">
          <div class="race-dashes"></div>
          <span class="race-car" style="left:${leftPct}%">🏎️</span>
          <span class="race-finish">🏁</span>
        </div>`;
    } else if (quiz.subject === 'bahasa') {
      // ULAR TANGGA TEKS: Benar naik, salah mundur
      const totalTiles = Math.max(4, quiz.maxPosition + 1);
      const cols = Math.min(6, totalTiles);
      let tilesHtml = '';
      for (let i = 0; i < totalTiles; i++) {
        const isCurrent = i === quiz.position;
        const isGoal = i === totalTiles - 1;
        const cls = ['snakes-tile'];
        if (isCurrent) cls.push('is-active');
        if (isGoal) cls.push('is-goal');
        else if (i > 0 && i % 2 === 1) cls.push('has-ladder');
        else if (i > 0) cls.push('has-snake');

        const label = i === 0 ? 'Start' : isGoal ? 'Finis' : 'Kotak ' + i;
        const token = isCurrent ? '♟️' : isGoal ? '🏆' : '';
        tilesHtml += `<div class="${cls.join(' ')}">${token ? `<span class="tile-token">${token}</span>` : ''}<span>${label}</span></div>`;
      }
      const diceChar = DICE_FACES[(quiz.diceValue || 1) - 1] || '🎲';
      const diceLabel = quiz.lastMoveText || 'Dadu';
      arena.innerHTML = `
        <div class="arena-title-row">
          <span>🎲 Ular Tangga Teks — Benar naik, salah mundur!</span>
          <span>Posisi: Kotak ${quiz.position} / ${totalTiles - 1}</span>
        </div>
        <div class="snakes-wrap">
          <div class="dice-widget" id="snakes-dice-widget" aria-label="Dadu permainan">
            <span class="dice-face" id="snakes-dice-face">${diceChar}</span>
            <span class="dice-label">${escapeHtml(diceLabel)}</span>
          </div>
          <div class="snakes-board" style="grid-template-columns:repeat(${cols},minmax(0,1fr))">${tilesHtml}</div>
        </div>`;
    } else {
      // HARTA KARUN KATA: Jawaban benar melayarkan kapal menuju harta
      const leftPct = 3 + ratio * 80;
      arena.innerHTML = `
        <div class="arena-title-row">
          <span>🗺️ Harta Karun Kata — Layarkan kapal ke pulau harta!</span>
          <span>Pelayaran: ${quiz.position} / ${quiz.maxPosition} mil</span>
        </div>
        <div class="treasure-sea">
          <div class="sea-waves"></div>
          <div class="sea-route"></div>
          <span class="sea-ship" style="left:${leftPct}%">⛵</span>
          <span class="sea-island">🏝️</span>
        </div>`;
    }
  }

  function renderQuizQuestion() {
    const quiz = state.quiz;
    const q = quiz.questions[quiz.index];
    const sub = getSubject(q.subject);

    $('quiz-game-badge').textContent = quiz.isMixed ? '🎯 Misi Gabungan' : `${sub.emoji} ${sub.gameName}`;
    $('quiz-game-badge').style.background = quiz.isMixed ? 'var(--amber-soft)' : sub.bg;
    $('quiz-game-badge').style.color = quiz.isMixed ? '#fde68a' : '#fff';
    $('quiz-level-badge').textContent = quiz.isMixed ? sub.name : getLevelName(quiz.level);
    $('quiz-points-chip').textContent = `${quiz.points} Poin`;
    $('quiz-progress-badge').textContent = `Soal ${quiz.index + 1} / ${quiz.questions.length}`;
    $('quiz-topic-tag').textContent = q.topic || 'Umum';

    const comboChip = $('quiz-combo-chip');
    if (quiz.combo >= 2) {
      comboChip.classList.remove('hidden');
      comboChip.textContent = `🔥 Combo ×${quiz.combo}`;
    } else {
      comboChip.classList.add('hidden');
    }

    $('lifeline-count').textContent = quiz.lifelinesLeft;
    $('btn-lifeline').disabled = quiz.lifelinesLeft <= 0;

    quiz.eliminatedIndices = [];
    quiz.answeredCurrent = false;

    renderGameArena();

    $('quiz-question-text').textContent = q.question;
    const optsWrap = $('quiz-options');
    optsWrap.innerHTML = q.options.map((opt, idx) => `
      <button type="button" class="option-btn" data-opt-idx="${idx}">
        <span class="option-key">${OPTION_LETTERS[idx]}</span>
        <span>${escapeHtml(opt)}</span>
      </button>`).join('');

    optsWrap.querySelectorAll('.option-btn').forEach((btn) => {
      btn.addEventListener('click', () => handleAnswerSelect(Number(btn.dataset.optIdx)));
    });

    const fb = $('quiz-feedback');
    fb.classList.add('hidden');
    fb.classList.remove('is-correct', 'is-wrong');

    startQuestionTimer();
  }

  function handleLifeline() {
    const quiz = state.quiz;
    if (!quiz || quiz.answeredCurrent || quiz.lifelinesLeft <= 0) return;

    const q = quiz.questions[quiz.index];
    const wrongIndices = shuffleArray([0, 1, 2, 3].filter((i) => i !== q.correctIndex)).slice(0, 2);
    quiz.lifelinesLeft -= 1;
    quiz.eliminatedIndices = wrongIndices;

    wrongIndices.forEach((idx) => {
      const btn = document.querySelector(`#quiz-options .option-btn[data-opt-idx="${idx}"]`);
      if (btn) {
        btn.disabled = true;
        btn.classList.add('eliminated');
      }
    });

    $('lifeline-count').textContent = quiz.lifelinesLeft;
    $('btn-lifeline').disabled = true;
    Sound.click();
    showToast('2 pilihan jawaban salah telah dihapus!', 'amber');
  }

  function handleAnswerSelect(selectedIdx) {
    const quiz = state.quiz;
    if (!quiz || quiz.answeredCurrent) return;
    if (quiz.eliminatedIndices.includes(selectedIdx)) return;

    quiz.answeredCurrent = true;
    stopQuestionTimer();

    const elapsedSec = (Date.now() - quiz.questionStartedAt) / 1000;
    const q = quiz.questions[quiz.index];
    const isCorrect = selectedIdx === q.correctIndex;

    let earned = 0;
    const bonusNotes = [];

    if (isCorrect) {
      quiz.combo += 1;
      if (quiz.combo > quiz.bestCombo) quiz.bestCombo = quiz.combo;
      earned = POINTS_PER_CORRECT;

      if (elapsedSec <= SPEED_LIMIT_SEC) {
        earned += SPEED_BONUS;
        bonusNotes.push(`+${SPEED_BONUS} kecepatan`);
      }
      if (quiz.combo >= 2) {
        earned += COMBO_BONUS;
        bonusNotes.push(`+${COMBO_BONUS} combo ×${quiz.combo}`);
      }
      quiz.points += earned;
      quiz.position = Math.min(quiz.maxPosition, quiz.position + 1);
      if (!quiz.isMixed && quiz.subject === 'bahasa') {
        quiz.diceValue = 4 + Math.floor(Math.random() * 3); // 4-6 untuk naik
        quiz.lastMoveText = 'Naik +1';
      }
      Sound.correct();
    } else {
      quiz.combo = 0;
      // Ular Tangga Teks: jawaban salah mundur 1 kotak
      if (!quiz.isMixed && quiz.subject === 'bahasa') {
        quiz.diceValue = 1 + Math.floor(Math.random() * 3); // 1-3 untuk mundur
        if (quiz.position > 0) {
          quiz.position = Math.max(0, quiz.position - 1);
          quiz.lastMoveText = 'Mundur -1';
        } else {
          quiz.lastMoveText = 'Tetap';
        }
      }
      Sound.wrong();
    }

    quiz.answers.push({
      question: q.question,
      subject: q.subject,
      options: q.options,
      selectedIndex: selectedIdx,
      correctIndex: q.correctIndex,
      steps: q.steps,
      isCorrect
    });

    document.querySelectorAll('#quiz-options .option-btn').forEach((btn) => {
      const idx = Number(btn.dataset.optIdx);
      btn.disabled = true;
      if (isCorrect && idx === selectedIdx) btn.classList.add('selected-correct');
      else if (!isCorrect && idx === selectedIdx) btn.classList.add('selected-wrong');
      else if (!isCorrect && idx === q.correctIndex) btn.classList.add('reveal-correct');
      else btn.classList.add('dimmed');
    });

    $('btn-lifeline').disabled = true;
    $('quiz-points-chip').textContent = `${quiz.points} Poin`;
    if (isCorrect) {
      $('quiz-points-chip').classList.add('bump');
      setTimeout(() => $('quiz-points-chip').classList.remove('bump'), 240);
    }

    renderGameArena();
    if (!quiz.isMixed && quiz.subject === 'bahasa') {
      const diceWidget = $('snakes-dice-widget');
      if (diceWidget) {
        diceWidget.classList.add('rolling');
        setTimeout(() => diceWidget.classList.remove('rolling'), 550);
      }
    }

    const fb = $('quiz-feedback');
    fb.classList.remove('hidden', 'is-correct', 'is-wrong');

    if (isCorrect) {
      fb.classList.add('is-correct');
      $('feedback-icon').textContent = '✓';
      $('feedback-title').textContent = 'Benar! Permainan maju';
      $('feedback-subtitle').textContent = bonusNotes.length
        ? `Mantap! Termasuk bonus: ${bonusNotes.join(' & ')}.`
        : 'Hebat! Poin bertambah dan langkahmu maju.';
      $('feedback-points').classList.remove('hidden');
      $('feedback-points').textContent = `+${earned}`;
      $('feedback-steps-box').classList.add('hidden');
    } else {
      fb.classList.add('is-wrong');
      $('feedback-icon').textContent = '!';
      $('feedback-title').textContent = (!quiz.isMixed && quiz.subject === 'bahasa')
        ? 'Kurang tepat — Pion mundur!'
        : 'Kurang tepat — Pelajari cara benar';
      $('feedback-subtitle').textContent = 'Simak langkah pengerjaan berikut sebelum melanjutkan.';
      $('feedback-points').classList.add('hidden');
      $('feedback-steps-box').classList.remove('hidden');
      $('feedback-correct-answer').textContent = `${OPTION_LETTERS[q.correctIndex]}. ${q.options[q.correctIndex]}`;
      $('feedback-steps-list').innerHTML = q.steps.map((st) => `<li>${escapeHtml(st)}</li>`).join('');
    }

    const isLast = quiz.index >= quiz.questions.length - 1;
    $('btn-next-label').textContent = isLast ? 'Lihat Hasil Akhir' : 'Soal Berikutnya';
  }

  function handleNextQuestion() {
    const quiz = state.quiz;
    if (!quiz || !quiz.answeredCurrent) return;
    if (quiz.index < quiz.questions.length - 1) {
      quiz.index += 1;
      Sound.click();
      renderQuizQuestion();
    } else {
      finishQuiz();
    }
  }

  function finishQuiz() {
    stopQuestionTimer();
    const quiz = state.quiz;
    const total = quiz.questions.length;
    const correct = quiz.answers.filter((a) => a.isCorrect).length;
    const pct = Math.round((correct / total) * 100);
    const passed = pct >= PASS_THRESHOLD;
    const durationSec = (Date.now() - quiz.startedAt) / 1000;

    const record = {
      id: 'score-' + Date.now(),
      date: new Date().toISOString(),
      isMixed: !!quiz.isMixed,
      subject: quiz.subject,
      level: quiz.level,
      correct,
      wrong: total - correct,
      total,
      pct,
      points: quiz.points,
      bestCombo: quiz.bestCombo,
      durationSec,
      passed
    };

    const { newlyUnlockedLevel } = Storage.recordGameResult(state.session.id, record);
    state.lastResult = Object.assign({}, record, { answers: quiz.answers.slice(), newlyUnlockedLevel });

    if (passed) {
      Sound.pass();
      launchConfetti();
    } else {
      Sound.fail();
    }

    navigate('result');
    renderResultScreen();
  }

  /* -------------------- 8. HASIL -------------------- */
  function renderResultScreen() {
    const res = state.lastResult;
    if (!res) { navigate('menu'); return; }

    const card = $('result-card');
    card.classList.toggle('is-failed', !res.passed);

    const fill = $('result-gauge-fill');
    fill.style.strokeDashoffset = String(GAUGE_CIRCUMFERENCE);
    requestAnimationFrame(() => {
      fill.style.strokeDashoffset = String(GAUGE_CIRCUMFERENCE * (1 - res.pct / 100));
    });

    $('result-pct').textContent = res.pct + '%';
    $('result-correct-count').textContent = `${res.correct} / ${res.total}`;
    $('result-points').textContent = `+${res.points}`;
    $('result-combo').textContent = `${res.bestCombo || 0}×`;
    $('result-time').textContent = formatDuration(res.durationSec);

    const gameLabel = res.isMixed
      ? 'Misi Gabungan'
      : `${getSubject(res.subject).gameName} (${getLevelName(res.level)})`;

    const unlockBanner = $('result-unlock-banner');
    const nextBtn = $('btn-next-level');
    const retryBtn = $('btn-retry-level');

    if (res.passed) {
      $('result-badge').textContent = 'LULUS LEVEL ✓';
      $('result-title').textContent = `Hebat! Lulus ${gameLabel}`;
      $('result-desc').textContent = `Skor Anda ${res.pct}% (memenuhi syarat minimal 70%).`;

      if (res.newlyUnlockedLevel) {
        unlockBanner.classList.remove('hidden');
        unlockBanner.textContent = `🎉 Level ${getLevelName(res.newlyUnlockedLevel)} sekarang terbuka!`;
      } else if (!res.isMixed && res.level === 3) {
        unlockBanner.classList.remove('hidden');
        unlockBanner.textContent = `🏆 Semua level di ${getSubject(res.subject).gameName} telah ditaklukkan!`;
      } else {
        unlockBanner.classList.add('hidden');
      }

      if (!res.isMixed && res.level < 3) {
        nextBtn.classList.remove('hidden');
        nextBtn.textContent = `Lanjut ${getLevelName(res.level + 1)} →`;
        retryBtn.className = 'btn btn-outline btn-lg';
      } else {
        nextBtn.classList.add('hidden');
        retryBtn.className = 'btn btn-primary btn-lg';
      }
    } else {
      $('result-badge').textContent = 'BELUM LULUS';
      $('result-title').textContent = `Belum Lulus ${gameLabel}`;
      $('result-desc').textContent = `Skor Anda ${res.pct}%. Dibutuhkan minimal 70% benar untuk membuka level berikutnya.`;
      unlockBanner.classList.add('hidden');
      nextBtn.classList.add('hidden');
      retryBtn.className = 'btn btn-primary btn-lg';
    }

    $('result-saved-meta').textContent = `Tersimpan: ${state.session.name} · ${state.session.school} · ${formatDateTime(res.date)}`;

    const review = $('result-review-list');
    review.classList.add('hidden');
    $('btn-toggle-review').textContent = 'Tampilkan Detail';
    review.innerHTML = res.answers.map((a, i) => `
      <div class="review-item ${a.isCorrect ? '' : 'wrong'}">
        <p class="review-item-q">${i + 1}. ${escapeHtml(a.question)}</p>
        <p class="review-item-ans">
          Jawaban Anda: <strong>${OPTION_LETTERS[a.selectedIndex]}. ${escapeHtml(a.options[a.selectedIndex])}</strong>
          ${a.isCorrect
            ? ' <span class="badge-pill badge-green">Benar</span>'
            : ` <span class="badge-pill badge-red">Salah</span> · Benar: <strong>${OPTION_LETTERS[a.correctIndex]}. ${escapeHtml(a.options[a.correctIndex])}</strong>`}
        </p>
        <ol class="review-item-steps">${a.steps.map((st) => `<li>${escapeHtml(st)}</li>`).join('')}</ol>
      </div>`).join('');
  }

  /* -------------------- EVENT BINDINGS -------------------- */
  function bindEvents() {
    document.querySelectorAll('[data-nav]').forEach((el) => {
      el.addEventListener('click', () => {
        Sound.click();
        navigate(el.dataset.nav);
      });
    });

    $('header-logout-btn').addEventListener('click', handleLogout);
    $('sound-toggle-btn').addEventListener('click', () => {
      const next = !Storage.isSoundEnabled();
      Storage.setSoundEnabled(next);
      updateSoundIcons();
      if (next) Sound.click();
      showToast(next ? 'Suara diaktifkan.' : 'Suara dimatikan.');
    });

    $('login-form').addEventListener('submit', handleLoginSubmit);

    // Session question count toggle (3 Soal / 5 Soal)
    document.querySelectorAll('.mode-btn[data-qpl]').forEach((btn) => {
      btn.addEventListener('click', () => {
        state.questionsPerLevel = Number(btn.dataset.qpl);
        Sound.click();
        renderMenuScreen();
      });
    });

    // Skor
    $('skor-filter-subject').addEventListener('change', renderSkorTable);
    $('skor-filter-status').addEventListener('change', renderSkorTable);
    $('btn-export-csv').addEventListener('click', exportScoresCsv);
    $('btn-reset-scores').addEventListener('click', () => {
      openConfirm('Reset Riwayat Skor?', 'Seluruh skor dan level terbuka akan dikembalikan ke awal.', 'Reset', () => {
        Storage.resetScores(state.session.id);
        closeConfirm();
        renderSkorScreen();
        showToast('Riwayat skor direset.');
      });
    });

    // Bank Soal
    $('btn-add-question').addEventListener('click', () => openQuestionModal(null));
    $('bank-search').addEventListener('input', renderBankSoalScreen);
    $('bank-filter-subject').addEventListener('change', renderBankSoalScreen);
    $('bank-filter-level').addEventListener('change', renderBankSoalScreen);
    $('close-question-modal').addEventListener('click', () => $('question-modal').classList.add('hidden'));
    $('cancel-question-modal').addEventListener('click', () => $('question-modal').classList.add('hidden'));
    $('question-form').addEventListener('submit', handleQuestionSubmit);

    // Materi Modal
    $('close-materi-modal').addEventListener('click', () => $('materi-modal').classList.add('hidden'));
    $('btn-materi-mark-read').addEventListener('click', () => {
      if (!state.currentMateriId) return;
      const marked = Storage.toggleMateriRead(state.session.id, state.currentMateriId);
      $('btn-materi-mark-read').textContent = marked ? '✓ Sudah Dibaca (Batal)' : 'Tandai Sudah Dibaca';
      if (marked) { Sound.correct(); showToast('Materi ditandai dibaca!', 'success'); }
      renderMateriScreen();
    });
    $('btn-materi-practice').addEventListener('click', () => {
      const m = MATERI.find((x) => x.id === state.currentMateriId);
      $('materi-modal').classList.add('hidden');
      if (m) {
        const data = Storage.getProfileData(state.session.id);
        const maxU = data.unlockedLevels[m.subject] || 1;
        if (m.level <= maxU) startQuiz(m.subject, m.level, false);
        else {
          showToast('Selesaikan level sebelumnya untuk membuka ' + getLevelName(m.level), 'amber');
          navigate('menu');
        }
      }
    });

    // Misi Gabungan
    $('btn-start-mixed-mission').addEventListener('click', startMixedMission);

    // Quiz
    $('btn-quit-quiz').addEventListener('click', () => {
      openConfirm('Keluar dari Permainan?', 'Sesi yang belum selesai tidak akan disimpan.', 'Keluar', () => {
        closeConfirm();
        const back = state.quiz && state.quiz.isMixed ? 'misi' : 'menu';
        state.quiz = null;
        navigate(back);
      });
    });
    $('btn-lifeline').addEventListener('click', handleLifeline);
    $('btn-next-question').addEventListener('click', handleNextQuestion);

    // Result
    $('btn-retry-level').addEventListener('click', () => {
      if (!state.lastResult) return;
      if (state.lastResult.isMixed) startMixedMission();
      else startQuiz(state.lastResult.subject, state.lastResult.level, false);
    });
    $('btn-next-level').addEventListener('click', () => {
      if (state.lastResult && !state.lastResult.isMixed && state.lastResult.level < 3) {
        startQuiz(state.lastResult.subject, state.lastResult.level + 1, false);
      }
    });
    $('btn-result-logout').addEventListener('click', handleLogout);
    $('btn-toggle-review').addEventListener('click', () => {
      const hidden = $('result-review-list').classList.toggle('hidden');
      $('btn-toggle-review').textContent = hidden ? 'Tampilkan Detail' : 'Sembunyikan Detail';
    });

    // Confirm Modal
    $('confirm-cancel-btn').addEventListener('click', closeConfirm);
    $('confirm-ok-btn').addEventListener('click', () => {
      if (typeof state.confirmCallback === 'function') state.confirmCallback();
    });

    ['question-modal', 'materi-modal', 'confirm-modal'].forEach((id) => {
      $(id).addEventListener('click', (e) => {
        if (e.target.id === id) {
          if (id === 'confirm-modal') closeConfirm();
          else $(id).classList.add('hidden');
        }
      });
    });

    // Keyboard shortcuts
    document.addEventListener('keydown', (e) => {
      if (state.screen !== 'quiz' || !state.quiz) return;
      if (!$('confirm-modal').classList.contains('hidden')) return;
      const k = e.key.toLowerCase();
      if (!state.quiz.answeredCurrent) {
        const map = { a: 0, b: 1, c: 2, d: 3, '1': 0, '2': 1, '3': 2, '4': 3 };
        if (k in map) { e.preventDefault(); handleAnswerSelect(map[k]); }
      } else if (k === 'enter' || k === ' ') {
        e.preventDefault();
        handleNextQuestion();
      }
    });
  }

  function init() {
    updateSoundIcons();
    bindEvents();
    const existing = Storage.getActiveSession();
    state.session = existing;
    navigate(existing ? 'menu' : 'login');
  }

  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init);
  else init();
})();
