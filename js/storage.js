/* ============================================================
   Jelajah LiterNum — LocalStorage Persistence Layer
   Multi-profil guru (nama + asal sekolah) di 1 perangkat
   ============================================================ */
(function () {
  'use strict';

  const KEY_ACTIVE_SESSION = 'liternum_active_session_v1';
  const KEY_PROFILES = 'liternum_profiles_v1';
  const KEY_PROFILE_DATA_PREFIX = 'liternum_data_v1_';
  const KEY_CUSTOM_QUESTIONS = 'liternum_custom_questions_v1';
  const KEY_OVERRIDDEN_DEFAULTS = 'liternum_edited_defaults_v1';
  const KEY_DELETED_DEFAULTS = 'liternum_deleted_defaults_v1';
  const KEY_SOUND = 'liternum_sound_v1';

  const memoryFallback = {};

  function safeGet(key, fallback) {
    try {
      const raw = window.localStorage.getItem(key);
      return raw ? JSON.parse(raw) : fallback;
    } catch (e) {
      return key in memoryFallback ? memoryFallback[key] : fallback;
    }
  }

  function safeSet(key, value) {
    memoryFallback[key] = value;
    try {
      window.localStorage.setItem(key, JSON.stringify(value));
    } catch (e) {
      // Ignore quota / privacy mode errors gracefully
    }
  }

  function safeRemove(key) {
    delete memoryFallback[key];
    try {
      window.localStorage.removeItem(key);
    } catch (e) {
      // Ignore
    }
  }

  function makeProfileId(name, school) {
    const clean = (str) => String(str || '').trim().toLowerCase().replace(/\s+/g, ' ');
    return encodeURIComponent(clean(name) + '||' + clean(school));
  }

  function defaultProfileData() {
    const unlocked = {};
    (window.AppData.SUBJECTS || []).forEach((s) => {
      unlocked[s.id] = 1; // Level 1 (Mudah) terbuka secara default
    });
    return {
      bonusPoints: 0,
      unlockedLevels: unlocked,
      scores: [],
      readMateri: [],
      claimedMissions: []
    };
  }

  function getActiveSession() {
    return safeGet(KEY_ACTIVE_SESSION, null);
  }

  function login(name, school) {
    const trimmedName = String(name).trim();
    const trimmedSchool = String(school).trim();
    const id = makeProfileId(trimmedName, trimmedSchool);
    const session = {
      id,
      name: trimmedName,
      school: trimmedSchool,
      loginAt: new Date().toISOString()
    };
    safeSet(KEY_ACTIVE_SESSION, session);

    const profiles = safeGet(KEY_PROFILES, []).filter((p) => p.id !== id);
    profiles.unshift({ id, name: trimmedName, school: trimmedSchool, lastLoginAt: session.loginAt });
    safeSet(KEY_PROFILES, profiles.slice(0, 6));

    const dataKey = KEY_PROFILE_DATA_PREFIX + id;
    if (!safeGet(dataKey, null)) {
      safeSet(dataKey, defaultProfileData());
    }
    return session;
  }

  function logout() {
    safeRemove(KEY_ACTIVE_SESSION);
  }

  function getRecentProfiles() {
    return safeGet(KEY_PROFILES, []);
  }

  function getProfileData(profileId) {
    if (!profileId) return defaultProfileData();
    const base = defaultProfileData();
    const saved = safeGet(KEY_PROFILE_DATA_PREFIX + profileId, {});
    return {
      bonusPoints: Number(saved.bonusPoints) || 0,
      unlockedLevels: Object.assign({}, base.unlockedLevels, saved.unlockedLevels || {}),
      scores: Array.isArray(saved.scores) ? saved.scores : [],
      readMateri: Array.isArray(saved.readMateri) ? saved.readMateri : [],
      claimedMissions: Array.isArray(saved.claimedMissions) ? saved.claimedMissions : []
    };
  }

  function saveProfileData(profileId, data) {
    if (!profileId) return;
    safeSet(KEY_PROFILE_DATA_PREFIX + profileId, data);
  }

  function recordGameResult(profileId, entry) {
    const data = getProfileData(profileId);
    data.scores.unshift(entry);
    let newlyUnlockedLevel = null;

    if (entry.passed && !entry.isMixed) {
      const currentMax = data.unlockedLevels[entry.subject] || 1;
      const nextLevel = entry.level + 1;
      if (nextLevel <= 3 && nextLevel > currentMax) {
        data.unlockedLevels[entry.subject] = nextLevel;
        newlyUnlockedLevel = nextLevel;
      }
    }

    saveProfileData(profileId, data);
    return { data, newlyUnlockedLevel };
  }

  function resetScores(profileId) {
    const data = getProfileData(profileId);
    data.scores = [];
    const unlocked = {};
    window.AppData.SUBJECTS.forEach((s) => { unlocked[s.id] = 1; });
    data.unlockedLevels = unlocked;
    saveProfileData(profileId, data);
    return data;
  }

  function toggleMateriRead(profileId, materiId) {
    const data = getProfileData(profileId);
    const idx = data.readMateri.indexOf(materiId);
    if (idx === -1) data.readMateri.push(materiId);
    else data.readMateri.splice(idx, 1);
    saveProfileData(profileId, data);
    return idx === -1;
  }

  function claimMission(profileId, missionId, reward) {
    const data = getProfileData(profileId);
    if (data.claimedMissions.includes(missionId)) return false;
    data.claimedMissions.push(missionId);
    data.bonusPoints += Number(reward) || 0;
    saveProfileData(profileId, data);
    return true;
  }

  function getAllQuestions() {
    const deleted = safeGet(KEY_DELETED_DEFAULTS, []);
    const edited = safeGet(KEY_OVERRIDDEN_DEFAULTS, {});
    const custom = safeGet(KEY_CUSTOM_QUESTIONS, []);

    const defaults = window.AppData.DEFAULT_QUESTIONS
      .filter((q) => !deleted.includes(q.id))
      .map((q) => (edited[q.id] ? Object.assign({}, q, edited[q.id]) : Object.assign({}, q)));

    return defaults.concat(custom.map((q) => Object.assign({}, q, { isCustom: true })));
  }

  function getCustomQuestionsCount() {
    return safeGet(KEY_CUSTOM_QUESTIONS, []).length;
  }

  function saveQuestion(payload) {
    const isDefault = window.AppData.DEFAULT_QUESTIONS.some((q) => q.id === payload.id);
    if (payload.id && isDefault) {
      const edited = safeGet(KEY_OVERRIDDEN_DEFAULTS, {});
      edited[payload.id] = {
        subject: payload.subject,
        level: Number(payload.level),
        topic: payload.topic,
        question: payload.question,
        options: payload.options,
        correctIndex: Number(payload.correctIndex),
        steps: payload.steps
      };
      safeSet(KEY_OVERRIDDEN_DEFAULTS, edited);
      return payload.id;
    }

    const custom = safeGet(KEY_CUSTOM_QUESTIONS, []);
    if (payload.id) {
      const idx = custom.findIndex((q) => q.id === payload.id);
      if (idx !== -1) {
        custom[idx] = Object.assign({}, custom[idx], payload, {
          level: Number(payload.level),
          correctIndex: Number(payload.correctIndex),
          isCustom: true
        });
        safeSet(KEY_CUSTOM_QUESTIONS, custom);
        return payload.id;
      }
    }

    const newId = 'custom-' + Date.now() + '-' + Math.floor(Math.random() * 1000);
    custom.unshift({
      id: newId,
      subject: payload.subject,
      level: Number(payload.level),
      topic: payload.topic || 'Umum',
      question: payload.question,
      options: payload.options,
      correctIndex: Number(payload.correctIndex),
      steps: payload.steps,
      isCustom: true
    });
    safeSet(KEY_CUSTOM_QUESTIONS, custom);
    return newId;
  }

  function deleteQuestion(questionId) {
    const isDefault = window.AppData.DEFAULT_QUESTIONS.some((q) => q.id === questionId);
    if (isDefault) {
      const deleted = safeGet(KEY_DELETED_DEFAULTS, []);
      if (!deleted.includes(questionId)) {
        deleted.push(questionId);
        safeSet(KEY_DELETED_DEFAULTS, deleted);
      }
      return;
    }
    const custom = safeGet(KEY_CUSTOM_QUESTIONS, []).filter((q) => q.id !== questionId);
    safeSet(KEY_CUSTOM_QUESTIONS, custom);
  }

  function isSoundEnabled() {
    return safeGet(KEY_SOUND, true) !== false;
  }

  function setSoundEnabled(enabled) {
    safeSet(KEY_SOUND, !!enabled);
  }

  window.AppStorage = {
    getActiveSession,
    login,
    logout,
    getRecentProfiles,
    getProfileData,
    recordGameResult,
    resetScores,
    toggleMateriRead,
    claimMission,
    getAllQuestions,
    getCustomQuestionsCount,
    saveQuestion,
    deleteQuestion,
    isSoundEnabled,
    setSoundEnabled
  };
})();
