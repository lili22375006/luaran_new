(function () {
  'use strict';

  const KEY_SOUND = 'liternum_sound_v1';
  let ctx = null;

  function isEnabled() {
    try {
      const v = localStorage.getItem(KEY_SOUND);
      return v === null ? true : v === 'true';
    } catch (e) {
      return true;
    }
  }

  function setEnabled(val) {
    try {
      localStorage.setItem(KEY_SOUND, val ? 'true' : 'false');
    } catch (e) {}
  }

  function getContext() {
    if (!ctx) {
      const AudioCtx = window.AudioContext || window.webkitAudioContext;
      if (AudioCtx) ctx = new AudioCtx();
    }
    if (ctx && ctx.state === 'suspended') ctx.resume().catch(() => {});
    return ctx;
  }

  function playTone(freq, startOffset, duration, type, gainPeak) {
    if (!isEnabled()) return;
    const ac = getContext();
    if (!ac) return;
    const now = ac.currentTime + (startOffset || 0);
    const osc = ac.createOscillator();
    const gain = ac.createGain();
    osc.type = type || 'sine';
    osc.frequency.setValueAtTime(freq, now);
    gain.gain.setValueAtTime(0.0001, now);
    gain.gain.exponentialRampToValueAtTime(gainPeak || 0.14, now + 0.02);
    gain.gain.exponentialRampToValueAtTime(0.0001, now + duration);
    osc.connect(gain);
    gain.connect(ac.destination);
    osc.start(now);
    osc.stop(now + duration + 0.02);
  }

  window.LiterNumSound = {
    isEnabled,
    setEnabled,
    click() { playTone(540, 0, 0.06, 'sine', 0.06); },
    correct() {
      playTone(523.25, 0, 0.14, 'triangle', 0.14);
      playTone(659.25, 0.08, 0.16, 'triangle', 0.14);
      playTone(783.99, 0.16, 0.24, 'triangle', 0.15);
    },
    wrong() {
      playTone(260, 0, 0.18, 'sawtooth', 0.08);
      playTone(210, 0.12, 0.24, 'sawtooth', 0.08);
    },
    pass() {
      playTone(523.25, 0, 0.15, 'triangle', 0.14);
      playTone(659.25, 0.1, 0.15, 'triangle', 0.14);
      playTone(783.99, 0.2, 0.15, 'triangle', 0.14);
      playTone(1046.5, 0.3, 0.42, 'triangle', 0.16);
    },
    fail() {
      playTone(330, 0, 0.2, 'triangle', 0.11);
      playTone(293.66, 0.16, 0.2, 'triangle', 0.11);
      playTone(246.94, 0.32, 0.35, 'triangle', 0.11);
    },
    claim() {
      playTone(698.46, 0, 0.12, 'triangle', 0.12);
      playTone(880, 0.09, 0.22, 'triangle', 0.14);
    }
  };
})();
