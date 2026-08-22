import Alpine from 'alpinejs';
import collapse from '@alpinejs/collapse';
import ApexCharts from 'apexcharts';
import i18n, {
  LANGUAGES,
  formatCurrency,
  formatCompact,
  formatDate,
  formatDateTime,
  formatTime,
  formatNumber,
} from './i18n.js';
import * as Q from './query.js';
import './pwa.js';

window.Alpine = Alpine;

// ─── Magics do Alpine expostos como globais ─────────────────────────────────
// As fábricas de página (dashboardPage(), builderPage(), …) são funções
// declaradas num <script>, fora do escopo de expressão do Alpine — que é onde
// o with(scope) coloca os magics. O Alpine injeta os magics no OBJETO DE DADOS
// (injectMagics), não no window, então um `$store` ou `$t` nu dentro dessas
// funções seria ReferenceError. Espelhamos os magics em window para que elas
// continuem legíveis. Alpine.store() devolve o mesmo proxy reativo do magic,
// então os getters que leem daqui continuam reativos.
window.$store = new Proxy(
  {},
  { get: (_target, name) => (typeof name === 'string' ? Alpine.store(name) : undefined) }
);
const registerMagic = Alpine.magic.bind(Alpine);
Alpine.magic = (name, callback) => {
  registerMagic(name, callback);
  Object.defineProperty(window, `$${name}`, { configurable: true, get: () => callback() });
};

Alpine.plugin(collapse);

// ─── localStorage helpers (espelham o persist do zustand) ───────────────────
function load(key, fallback) {
  try {
    const raw = localStorage.getItem(key);
    if (!raw) return fallback;
    const parsed = JSON.parse(raw);
    // zustand persist embrulha o estado em { state, version }
    return parsed && parsed.state ? parsed.state : parsed;
  } catch (_) {
    return fallback;
  }
}
function save(key, state) {
  try {
    localStorage.setItem(key, JSON.stringify({ state, version: 0 }));
  } catch (_) {}
}

const clone = (value) => JSON.parse(JSON.stringify(value ?? null));

// ─── Namespace do template: dados do Blade + helpers do query.js ────────────
window.SV = Object.assign(window.SV || {}, Q, {
  formatCurrency,
  formatCompact,
  formatDate,
  formatDateTime,
  formatTime,
  formatNumber,
  clone,
});
const SV = window.SV;

// ─── Magics de i18n e formatação ────────────────────────────────────────────
// Cada magic toca `ui.lang` para que x-text/x-bind reavaliem na troca de idioma.
const touchLang = () => {
  const ui = Alpine.store('ui');
  if (ui) return ui.lang;
  return undefined;
};

Alpine.magic('t', () => (key, params) => {
  touchLang();
  return i18n.t(key, params);
});
Alpine.magic('tArray', () => (key) => {
  touchLang();
  return i18n.tArray(key);
});
Alpine.magic('currency', () => (value) => {
  touchLang();
  return formatCurrency(value, i18n.lang);
});
Alpine.magic('compact', () => (value) => {
  touchLang();
  return formatCompact(value, i18n.lang);
});
Alpine.magic('date', () => (iso) => {
  touchLang();
  return formatDate(iso, i18n.lang);
});
Alpine.magic('datetime', () => (iso) => {
  touchLang();
  return formatDateTime(iso, i18n.lang);
});
Alpine.magic('time', () => (iso) => {
  touchLang();
  return formatTime(iso, i18n.lang);
});
Alpine.magic('number', () => (value) => {
  touchLang();
  return formatNumber(value, i18n.lang);
});
Alpine.magic('lang', () => {
  touchLang();
  return i18n.lang;
});
/** Imagem determinística por seed — mesmo helper do React, sem picsum. */
Alpine.magic('img', () => (seed, w, h) => Q.svImage(seed, w, h));
/** Chama qualquer helper de query.js reagindo à troca de idioma. */
Alpine.magic('svH', () => (name, ...args) => {
  touchLang();
  const fn = SV[name];
  return typeof fn === 'function' ? fn(...args) : undefined;
});

// ─── UI store — chave sv-ui (tema, sidebar, avisos, cookies) ────────────────
let toastId = 0;
const savedUi = load('sv-ui', {});
Alpine.store('ui', {
  darkMode: savedUi.darkMode ?? false,
  sidebarCollapsed: savedUi.sidebarCollapsed ?? false,
  sidebarMobileOpen: false,
  toasts: [],
  cookiesAccepted: savedUi.cookiesAccepted ?? false,
  showCookieBanner: false,
  /** Avisar a cada resposta recebida — usado nas configurações. */
  notifyOnResponse: savedUi.notifyOnResponse ?? true,
  lang: i18n.lang,

  init() {
    this.applyTheme();
    Alpine.effect(() => {
      this.darkMode;
      this.sidebarCollapsed;
      this.cookiesAccepted;
      this.notifyOnResponse;
      this.applyTheme();
      save('sv-ui', {
        darkMode: this.darkMode,
        sidebarCollapsed: this.sidebarCollapsed,
        cookiesAccepted: this.cookiesAccepted,
        notifyOnResponse: this.notifyOnResponse,
      });
    });
    document.addEventListener('i18n:changed', (e) => {
      this.lang = e.detail.lang;
    });
    if (!this.cookiesAccepted) {
      setTimeout(() => this.openCookieBanner(), 800);
    }
  },
  applyTheme() {
    const root = document.documentElement;
    if (this.darkMode) root.classList.add('dark');
    else root.classList.remove('dark');
  },
  toggleDarkMode() {
    this.darkMode = !this.darkMode;
  },
  setDarkMode(v) {
    this.darkMode = v;
  },
  toggleSidebar() {
    this.sidebarCollapsed = !this.sidebarCollapsed;
  },
  toggleSidebarMobile(v) {
    this.sidebarMobileOpen = v !== undefined ? v : !this.sidebarMobileOpen;
  },
  setNotifyOnResponse(v) {
    this.notifyOnResponse = v;
  },
  setLang(lang) {
    i18n.setLang(lang);
    this.lang = lang;
  },
  get languages() {
    return LANGUAGES;
  },
  get currentLanguage() {
    return LANGUAGES.find((l) => l.code === this.lang) || LANGUAGES[0];
  },

  notify(message, type = 'info', duration = 4000) {
    const id = ++toastId;
    this.toasts.push({ id, message, type, duration });
    setTimeout(() => this.dismissToast(id), duration);
  },
  notifySuccess(m) {
    this.notify(m, 'success');
  },
  notifyError(m) {
    this.notify(m, 'error');
  },
  notifyWarning(m) {
    this.notify(m, 'warning');
  },
  dismissToast(id) {
    const i = this.toasts.findIndex((t) => t.id === id);
    if (i !== -1) this.toasts.splice(i, 1);
  },
  acceptCookies() {
    this.cookiesAccepted = true;
    this.showCookieBanner = false;
  },
  declineCookies() {
    this.cookiesAccepted = false;
    this.showCookieBanner = false;
  },
  openCookieBanner() {
    this.showCookieBanner = true;
  },
  closeCookieBanner() {
    this.showCookieBanner = false;
  },
});

// ─── Auth store — chave sv-auth (demo pesquisa@sondagem.com / demo123) ──────
Alpine.store('auth', {
  user: load('sv-auth', { user: null }).user ?? null,

  init() {
    if (SV.user && !this.user) {
      this.user = SV.user;
    }
    Alpine.effect(() => {
      this.user;
      save('sv-auth', { user: this.user });
    });
  },
  get isAuthenticated() {
    return this.user !== null;
  },
  setUser(user) {
    this.user = user;
  },
  logout() {
    this.user = null;
  },
  updateProfile(patch) {
    if (!this.user) return;
    this.user = { ...this.user, ...patch };
    save('sv-auth', { user: this.user });
  },
});

// ─── Survey store — chave sv-data ───────────────────────────────────────────
// Espelha survey/react stores/survey.ts: formulários, respostas, contatos e
// modelos, com as mesmas ações (publicar, encerrar, duplicar, reordenar…).
const nextId = (rows) => (rows.length ? Math.max(...rows.map((r) => r.id)) + 1 : 1);
const uid = (prefix) => `${prefix}${Math.random().toString(36).slice(2, 8)}`;

/** Reescreve os ids das perguntas/opções ao copiar um formulário ou modelo. */
function cloneQuestions(questions, logic) {
  const idMap = new Map();
  const cloned = Q.ordered(questions).map((q, index) => {
    const id = uid('q');
    idMap.set(q.id, id);
    return {
      ...q,
      id,
      order: index,
      choices: q.choices.map((c, i) => ({ id: `${id}-o${i + 1}`, label: c.label })),
      rows: [...q.rows],
      columns: [...q.columns],
    };
  });
  const rules = (logic || [])
    .filter((r) => idMap.has(r.questionId) && idMap.has(r.targetId))
    .map((r) => ({ ...r, id: uid('r'), questionId: idMap.get(r.questionId), targetId: idMap.get(r.targetId) }));
  return { questions: cloned, logic: rules };
}

function uniqueSlug(surveys, base) {
  let slug = base || 'formulario';
  let n = 2;
  while (surveys.some((s) => s.slug === slug)) slug = `${base}-${n++}`;
  return slug;
}

const seed = () => ({
  surveys: clone(SV.surveys || []),
  responses: clone(SV.responses || []),
  contacts: clone(SV.contacts || []),
  templates: clone(SV.templates || []),
});

const savedData = load('sv-data', {});
Alpine.store('survey', {
  surveys: savedData.surveys ?? clone(SV.surveys || []),
  responses: savedData.responses ?? clone(SV.responses || []),
  contacts: savedData.contacts ?? clone(SV.contacts || []),
  templates: savedData.templates ?? clone(SV.templates || []),

  init() {
    Alpine.effect(() => {
      this.surveys.length;
      this.responses.length;
      this.contacts.length;
      this.templates.length;
      this.persist();
    });
  },

  persist() {
    save('sv-data', {
      surveys: this.surveys,
      responses: this.responses,
      contacts: this.contacts,
      templates: this.templates,
    });
  },

  // ── Lookups ──
  surveyById(id) {
    return this.surveys.find((s) => s.id === Number(id)) ?? null;
  },
  surveyBySlug(slug) {
    return this.surveys.find((s) => s.slug === slug) ?? null;
  },
  templateById(id) {
    return this.templates.find((t) => t.id === Number(id)) ?? null;
  },
  contactById(id) {
    return id === null || id === undefined ? null : this.contacts.find((c) => c.id === id) ?? null;
  },
  responsesOf(surveyId) {
    return this.responses.filter((r) => r.surveyId === Number(surveyId));
  },

  // ── Formulários ──
  addSurvey(title, description = '') {
    const now = new Date().toISOString();
    const survey = {
      id: nextId(this.surveys),
      slug: uniqueSlug(this.surveys, Q.slugify(title)),
      title,
      description,
      status: 'rascunho',
      coverSeed: Q.slugify(title) || 'novo',
      color: '#465fff',
      questions: [Q.blankQuestion('texto-curto', uid('q'), 0)],
      logic: [],
      thankYou: 'Obrigado por responder!',
      createdAt: now,
      publishedAt: '',
      closesAt: null,
      views: 0,
    };
    this.surveys.push(survey);
    return survey;
  },

  createFromTemplate(templateId, title) {
    const template = this.templateById(templateId);
    if (!template) return null;
    const now = new Date().toISOString();
    const name = (title || '').trim() || template.name;
    const { questions, logic } = cloneQuestions(template.questions, []);
    const survey = {
      id: nextId(this.surveys),
      slug: uniqueSlug(this.surveys, Q.slugify(name)),
      title: name,
      description: template.objective,
      status: 'rascunho',
      coverSeed: template.slug,
      color: template.color,
      questions,
      logic,
      thankYou: 'Obrigado por responder!',
      createdAt: now,
      publishedAt: '',
      closesAt: null,
      views: 0,
    };
    this.surveys.push(survey);
    return survey;
  },

  updateSurvey(id, patch) {
    const s = this.surveyById(id);
    if (!s) return;
    Object.assign(s, patch);
    this.persist();
  },

  removeSurvey(id) {
    this.surveys = this.surveys.filter((s) => s.id !== Number(id));
    this.responses = this.responses.filter((r) => r.surveyId !== Number(id));
  },

  duplicateSurvey(id) {
    const source = this.surveyById(id);
    if (!source) return null;
    const { questions, logic } = cloneQuestions(source.questions, source.logic);
    const copy = {
      ...clone(source),
      id: nextId(this.surveys),
      slug: uniqueSlug(this.surveys, `${source.slug}-copia`),
      title: `${source.title} (cópia)`,
      status: 'rascunho',
      questions,
      logic,
      createdAt: new Date().toISOString(),
      publishedAt: '',
      closesAt: null,
      views: 0,
    };
    this.surveys.push(copy);
    return copy;
  },

  publishSurvey(id) {
    const s = this.surveyById(id);
    if (!s) return;
    s.status = 'publicado';
    s.publishedAt = s.publishedAt || new Date().toISOString();
    s.closesAt = null;
    this.persist();
  },

  closeSurvey(id) {
    const s = this.surveyById(id);
    if (!s) return;
    s.status = 'encerrado';
    s.closesAt = new Date().toISOString();
    this.persist();
  },

  reopenSurvey(id) {
    const s = this.surveyById(id);
    if (!s) return;
    s.status = 'publicado';
    s.closesAt = null;
    this.persist();
  },

  registerView(id) {
    const s = this.surveyById(id);
    if (!s) return;
    s.views += 1;
    this.persist();
  },

  // ── Perguntas ──
  addQuestion(surveyId, type) {
    const survey = this.surveyById(surveyId);
    if (!survey) return null;
    const question = Q.blankQuestion(type, uid('q'), survey.questions.length);
    survey.questions.push(question);
    this.persist();
    return question;
  },

  updateQuestion(surveyId, questionId, patch) {
    const survey = this.surveyById(surveyId);
    if (!survey) return;
    const q = survey.questions.find((x) => x.id === questionId);
    if (!q) return;
    Object.assign(q, patch);
    this.persist();
  },

  removeQuestion(surveyId, questionId) {
    const survey = this.surveyById(surveyId);
    if (!survey) return;
    const questions = Q.ordered(survey.questions).filter((q) => q.id !== questionId);
    questions.forEach((q, i) => {
      q.order = i;
    });
    survey.questions = questions;
    // Regras que citam a pergunta removida deixam de existir.
    survey.logic = survey.logic.filter((r) => r.questionId !== questionId && r.targetId !== questionId);
    this.persist();
  },

  moveQuestion(surveyId, from, to) {
    const survey = this.surveyById(surveyId);
    if (!survey) return;
    const list = Q.ordered(survey.questions);
    if (from < 0 || from >= list.length) return;
    const target = Math.max(0, Math.min(to, list.length - 1));
    const [moved] = list.splice(from, 1);
    list.splice(target, 0, moved);
    list.forEach((q, i) => {
      q.order = i;
    });
    survey.questions = list;
    this.persist();
  },

  duplicateQuestion(surveyId, questionId) {
    const survey = this.surveyById(surveyId);
    if (!survey) return;
    const list = Q.ordered(survey.questions);
    const index = list.findIndex((q) => q.id === questionId);
    if (index === -1) return;
    const id = uid('q');
    const source = clone(list[index]);
    const copy = {
      ...source,
      id,
      title: `${source.title} (cópia)`,
      choices: source.choices.map((c, i) => ({ id: `${id}-o${i + 1}`, label: c.label })),
      rows: [...source.rows],
      columns: [...source.columns],
    };
    list.splice(index + 1, 0, copy);
    list.forEach((q, i) => {
      q.order = i;
    });
    survey.questions = list;
    this.persist();
  },

  // ── Lógica ──
  addRule(surveyId) {
    const survey = this.surveyById(surveyId);
    if (!survey || survey.questions.length < 2) return;
    const list = Q.ordered(survey.questions);
    survey.logic.push({
      id: uid('r'),
      questionId: list[0].id,
      operator: 'igual',
      value: list[0].choices[0] ? list[0].choices[0].label : '',
      action: 'pular-para',
      targetId: list[list.length - 1].id,
    });
    this.persist();
  },

  updateRule(surveyId, ruleId, patch) {
    const survey = this.surveyById(surveyId);
    if (!survey) return;
    const rule = survey.logic.find((r) => r.id === ruleId);
    if (!rule) return;
    Object.assign(rule, patch);
    this.persist();
  },

  removeRule(surveyId, ruleId) {
    const survey = this.surveyById(surveyId);
    if (!survey) return;
    survey.logic = survey.logic.filter((r) => r.id !== ruleId);
    this.persist();
  },

  // ── Respostas e contatos ──
  registerResponse(input) {
    const survey = this.surveyById(input.surveyId);
    const now = new Date().toISOString();

    // Se a pessoa deixou um e-mail, ela vira (ou reencontra) um contato.
    let contactId = null;
    const emailQuestion = survey ? survey.questions.find((q) => q.type === 'email') : undefined;
    const emailAnswer = emailQuestion
      ? input.answers.find((a) => a.questionId === emailQuestion.id)
      : undefined;
    const email =
      emailAnswer && typeof emailAnswer.value === 'string' ? emailAnswer.value.trim().toLowerCase() : '';

    if (email) {
      const found = this.contacts.find((c) => c.email.toLowerCase() === email);
      if (found) {
        contactId = found.id;
        found.responseCount += 1;
        found.lastAt = now;
      } else {
        const created = {
          id: nextId(this.contacts),
          name: email.split('@')[0].replace(/[._-]/g, ' '),
          email,
          avatar: '',
          tags: ['novo'],
          responseCount: 1,
          lastAt: now,
        };
        contactId = created.id;
        this.contacts.push(created);
      }
    }

    const response = {
      id: nextId(this.responses),
      surveyId: Number(input.surveyId),
      at: now,
      durationSec: input.durationSec,
      completed: input.completed,
      source: input.source,
      contactId,
      answers: clone(input.answers),
    };

    this.responses.push(response);
    return response;
  },

  removeResponse(id) {
    this.responses = this.responses.filter((r) => r.id !== id);
  },

  updateContact(id, patch) {
    const c = this.contactById(id);
    if (!c) return;
    Object.assign(c, patch);
    this.persist();
  },

  removeContact(id) {
    this.contacts = this.contacts.filter((c) => c.id !== id);
    this.responses.forEach((r) => {
      if (r.contactId === id) r.contactId = null;
    });
    this.persist();
  },

  reset() {
    const fresh = seed();
    this.surveys = fresh.surveys;
    this.responses = fresh.responses;
    this.contacts = fresh.contacts;
    this.templates = fresh.templates;
    this.persist();
  },
});

// ─── Filling store — chave sv-filling (preenchimento em andamento) ──────────
const savedFilling = load('sv-filling', {});
Alpine.store('filling', {
  slug: savedFilling.slug ?? null,
  index: savedFilling.index ?? 0,
  answers: savedFilling.answers ?? {},
  startedAt: savedFilling.startedAt ?? null,
  submitted: savedFilling.submitted ?? false,
  submittedAnswers: savedFilling.submittedAnswers ?? {},

  init() {
    Alpine.effect(() => {
      this.slug;
      this.index;
      this.submitted;
      Object.keys(this.answers).length;
      this.persist();
    });
  },

  persist() {
    save('sv-filling', {
      slug: this.slug,
      index: this.index,
      answers: this.answers,
      startedAt: this.startedAt,
      submitted: this.submitted,
      submittedAnswers: this.submittedAnswers,
    });
  },

  start(survey) {
    if (this.slug === survey.slug && !this.submitted) {
      // Retoma o rascunho persistido do mesmo formulário.
      if (this.startedAt === null) this.startedAt = new Date().toISOString();
      return;
    }
    this.slug = survey.slug;
    this.index = Q.firstQuestionIndex(survey, {});
    this.answers = {};
    this.startedAt = new Date().toISOString();
    this.submitted = false;
    this.submittedAnswers = {};
    this.persist();
  },

  setAnswer(questionId, value) {
    this.answers = { ...this.answers, [questionId]: value };
    this.persist();
  },

  goNext(survey) {
    const next = Q.nextQuestionIndex(survey, this.index, this.answers);
    this.index = Math.min(next, Q.ordered(survey.questions).length);
  },

  goBack(survey) {
    this.index = Q.previousQuestionIndex(survey, this.index, this.answers);
  },

  submit(survey) {
    const started = this.startedAt ? new Date(this.startedAt).getTime() : Date.now();
    const durationSec = Math.max(20, Math.round((Date.now() - started) / 1000));
    const answers = Q.mapToAnswers(this.answers);
    this.submitted = true;
    this.submittedAnswers = { ...this.answers };
    this.index = Q.ordered(survey.questions).length;
    this.persist();
    return { answers, durationSec };
  },

  restart() {
    this.slug = null;
    this.index = 0;
    this.answers = {};
    this.startedAt = null;
    this.submitted = false;
    this.submittedAnswers = {};
    this.persist();
  },

  isLast(survey) {
    return Q.nextQuestionIndex(survey, this.index, this.answers) >= Q.ordered(survey.questions).length;
  },

  /** Só as perguntas alcançáveis contam na barra de progresso. */
  progress(survey) {
    const path = Q.reachableQuestions(survey, this.answers);
    const qs = Q.ordered(survey.questions);
    const currentId = qs[this.index] ? qs[this.index].id : undefined;
    const at = path.findIndex((q) => q.id === currentId);
    const total = Math.max(1, path.length);
    const current = at === -1 ? total : at + 1;
    return { current, total, percent: Math.round(((current - 1) / total) * 100) };
  },
});

// ─── Utilidades usadas pelas fábricas de página ─────────────────────────────
SV.initials = (name) =>
  !name
    ? '?'
    : String(name)
        .trim()
        .split(/\s+/)
        .slice(0, 2)
        .map((w) => (w[0] || '').toUpperCase())
        .join('');

/** "Há 12 min" / "Há 2 h" / "Há 3 dias" a partir de um ISO. */
SV.relativeTime = (iso) => {
  const diff = Math.round((Date.now() - new Date(iso).getTime()) / 60000);
  if (diff < 60) return i18n.t('time.minutes', { count: Math.max(1, diff) });
  if (diff < 60 * 24) return i18n.t('time.hours', { count: Math.round(diff / 60) });
  return i18n.t('time.days', { count: Math.round(diff / (60 * 24)) });
};

/** Copia texto para a área de transferência sem quebrar em navegador restrito. */
SV.copyText = async (text) => {
  try {
    await navigator.clipboard.writeText(text);
    return true;
  } catch (_) {
    return false;
  }
};

// ─── Gráfico de área (única série que usa ApexCharts) ──────────────────────
// Todos os outros gráficos do resumo são SVG/CSS próprios.
window.ApexCharts = ApexCharts;

/** Opções da série "respostas por dia" — espelha o ApexChart do React. */
SV.responsesChartOptions = (series) => {
  const dark = Alpine.store('ui') && Alpine.store('ui').darkMode;
  const fg = dark ? '#98a2b3' : '#667085';
  const grid = dark ? '#1f2937' : '#e4e7ec';
  const dayLabel = (iso) => {
    const d = new Date(`${iso}T12:00:00`);
    return `${String(d.getDate()).padStart(2, '0')}/${String(d.getMonth() + 1).padStart(2, '0')}`;
  };
  return {
    chart: {
      type: 'area',
      height: 300,
      fontFamily: 'Outfit, sans-serif',
      foreColor: fg,
      toolbar: { show: false },
      zoom: { enabled: false },
    },
    series: [{ name: i18n.t('dashboard.charts.responsesSeries'), data: series.map((p) => p.value) }],
    xaxis: { categories: series.map((p) => dayLabel(p.label)), tickAmount: 8 },
    yaxis: { labels: { formatter: (v) => String(Math.round(v)) } },
    fill: { type: 'gradient', gradient: { opacityFrom: 0.4, opacityTo: 0.05 } },
    stroke: { curve: 'smooth', width: 2 },
    colors: ['#465fff', '#12b76a', '#f79009', '#f04438', '#0ba5ec'],
    grid: { borderColor: grid, strokeDashArray: 4 },
    dataLabels: { enabled: false },
    legend: { labels: { colors: fg } },
    tooltip: { theme: dark ? 'dark' : 'light' },
  };
};

/**
 * Caixa de gráfico reutilizável: `x-data="svChartBox(() => SV.responsesChartOptions(series))"`.
 * Recria o gráfico quando o tema ou o idioma mudam.
 */
window.svChartBox = (build) => ({
  chart: null,
  init() {
    this.$nextTick(() => this.render());
    this.$watch('$store.ui.darkMode', () => this.rebuild());
    this.$watch('$store.ui.lang', () => this.rebuild());
  },
  render() {
    if (!this.$el) return;
    this.chart = new ApexCharts(this.$el, build());
    this.chart.render();
  },
  rebuild() {
    if (this.chart) {
      this.chart.destroy();
      this.chart = null;
    }
    this.$el.innerHTML = '';
    this.render();
  },
});

// Traduz os nós estáticos [data-i18n] assim que o Alpine sobe.
document.addEventListener('alpine:initialized', () => i18n.applyDom(document));

Alpine.start();
