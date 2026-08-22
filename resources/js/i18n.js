// ─── i18n — espelha survey/react src/i18n + lib/format ──────────────────────
// Os mesmos pacotes pt-BR/en/es, com interpolação no estilo i18next ({{x}}) e
// pluralização por sufixo `_one`/`_other`. Exposto como helper puro (atributos
// data-i18n) e como magic do Alpine (`$t`) para o Blade traduzir reativamente.
import ptBR from './locales/pt-BR.json';
import en from './locales/en.json';
import es from './locales/es.json';

export const LANGUAGES = [
  { code: 'pt-BR', label: 'Português', flag: '🇧🇷' },
  { code: 'en', label: 'English', flag: '🇺🇸' },
  { code: 'es', label: 'Español', flag: '🇪🇸' },
];

const RESOURCES = { 'pt-BR': ptBR, en, es };
const FALLBACK = 'pt-BR';

function detect() {
  try {
    const stored = localStorage.getItem('lang');
    if (stored && RESOURCES[stored]) return stored;
    const nav = (navigator.language || '').toLowerCase();
    if (nav.startsWith('pt')) return 'pt-BR';
    if (nav.startsWith('es')) return 'es';
    if (nav.startsWith('en')) return 'en';
  } catch (_) {}
  return FALLBACK;
}

function lookup(dict, key) {
  return key.split('.').reduce((o, k) => (o && o[k] != null ? o[k] : undefined), dict);
}

function interpolate(str, params) {
  return str.replace(/\{\{\s*(\w+)\s*\}\}/g, (_, name) =>
    params[name] != null ? String(params[name]) : ''
  );
}

const LOCALE_MAP = {
  'pt-BR': { locale: 'pt-BR', currency: 'BRL' },
  en: { locale: 'en-US', currency: 'USD' },
  es: { locale: 'es-ES', currency: 'EUR' },
};

// ─── helpers de formatação — espelham survey/react src/lib/format.ts ────────
function cfg(lang) {
  return LOCALE_MAP[lang] || LOCALE_MAP[FALLBACK];
}

export function formatCurrency(value, lang) {
  const c = cfg(lang);
  return new Intl.NumberFormat(c.locale, {
    style: 'currency',
    currency: c.currency,
    minimumFractionDigits: 2,
    maximumFractionDigits: 2,
  }).format(value);
}

export function formatCompact(value, lang) {
  const c = cfg(lang);
  return new Intl.NumberFormat(c.locale, { notation: 'compact', maximumFractionDigits: 1 }).format(value);
}

export function formatDateTime(iso, lang) {
  const c = cfg(lang);
  return new Intl.DateTimeFormat(c.locale, { dateStyle: 'short', timeStyle: 'short' }).format(new Date(iso));
}

export function formatDate(iso, lang) {
  const c = cfg(lang);
  return new Intl.DateTimeFormat(c.locale, { dateStyle: 'medium' }).format(new Date(iso));
}

export function formatTime(iso, lang) {
  const c = cfg(lang);
  return new Intl.DateTimeFormat(c.locale, { timeStyle: 'short' }).format(new Date(iso));
}

export function formatNumber(value, lang) {
  const c = cfg(lang);
  return new Intl.NumberFormat(c.locale).format(value);
}

class I18n {
  constructor() {
    this.lang = detect();
    this.dict = RESOURCES[this.lang] || RESOURCES[FALLBACK];
    this.fallbackDict = RESOURCES[FALLBACK];
  }

  t(key, params = {}) {
    // Pluralização: com `count` procura `${key}_one` / `${key}_other`.
    let realKey = key;
    if (params && typeof params.count === 'number') {
      const suffix = params.count === 1 ? '_one' : '_other';
      if (lookup(this.dict, key + suffix) != null || lookup(this.fallbackDict, key + suffix) != null) {
        realKey = key + suffix;
      }
    }
    let val = lookup(this.dict, realKey);
    if (val == null) val = lookup(this.fallbackDict, realKey);
    if (typeof val !== 'string') return key;
    return interpolate(val, params);
  }

  /** Valor de array em `key` (listas traduzidas). */
  tArray(key) {
    let val = lookup(this.dict, key);
    if (val == null) val = lookup(this.fallbackDict, key);
    return Array.isArray(val) ? val : [];
  }

  setLang(lang) {
    if (!RESOURCES[lang]) return;
    this.lang = lang;
    this.dict = RESOURCES[lang];
    try {
      localStorage.setItem('lang', lang);
    } catch (_) {}
    document.documentElement.lang = lang;
    this.applyDom(document);
    document.dispatchEvent(new CustomEvent('i18n:changed', { detail: { lang } }));
  }

  /** Tradução estática para nós fora do Alpine (antes da hidratação). */
  applyDom(root) {
    (root || document).querySelectorAll('[data-i18n]').forEach((el) => {
      const v = this.t(el.getAttribute('data-i18n'));
      if (typeof v === 'string') el.textContent = v;
    });
    (root || document).querySelectorAll('[data-i18n-ph]').forEach((el) => {
      const v = this.t(el.getAttribute('data-i18n-ph'));
      if (typeof v === 'string') el.setAttribute('placeholder', v);
    });
  }

  formatCurrency(value) {
    return formatCurrency(value, this.lang);
  }
  formatCompact(value) {
    return formatCompact(value, this.lang);
  }
  formatDate(iso) {
    return formatDate(iso, this.lang);
  }
  formatDateTime(iso) {
    return formatDateTime(iso, this.lang);
  }
}

const i18n = new I18n();
window.I18n = i18n;
document.documentElement.lang = i18n.lang;

export default i18n;
