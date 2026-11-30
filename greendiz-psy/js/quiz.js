(function () {
  'use strict';
  const tariffOrder = ['mini', 'medium', 'pro'];
  const addOrder = ['page', 'toolkit', 'autopost'];
  const addCopy = {
    autopost: { phrase: 'автопубликацию анонсов', note: 'Анонсы новых статей уходят в Telegram, VK и MAX.' },
    toolkit: { phrase: 'дополнительные интерактивы сверх включённых в тариф', note: 'Сверх 1–3 интерактивов, которые входят в Medium. От пяти дополнительных — скидка.' },
    page: { phrase: 'страницу курса', note: 'Если страница больше небольшой: мини-лендинг с программой, датами и заявкой.' },
  };
  const questions = [
    {
      q: 'Что сейчас для вас важнее всего?',
      short: 'Приоритет',
      impact: 'Этот ответ задаёт минимальный тариф. Остальные ответы могут поднять его: например, блог и интерактивы входят только в Medium.',
      answers: [
        { text: 'Чтобы было куда отправить клиента: кто я, чем помогаю, цены, как записаться', say: 'Мне нужно, чтобы было куда отправить клиента по ссылке: кто я, чем помогаю, цены и как записаться.', level: 1, why: 'вам нужна страница, на которую можно отправить клиента по одной ссылке: кто вы, чем помогаете, цены и как записаться.' },
        { text: 'Чтобы меня находили в поиске и в ответах нейросетей', say: 'Хочу, чтобы меня находили в поиске и в ответах нейросетей.', level: 2, why: 'вы хотите, чтобы вас находили: в Medium есть блог и основы SEO и GEO.' },
        { text: 'Нужно что-то своё: особая структура или новая механика', say: 'Мне нужно что-то своё: особая структура или новая механика.', level: 3, why: 'вам нужен индивидуальный состав: это задачи тарифа Pro.' },
        { text: 'Пока не знаю', say: 'Пока не знаю, что именно мне нужно.', level: 1 },
      ],
    },
    {
      q: 'Пишете ли вы посты или статьи?',
      short: 'Канал или соцсети',
      impact: 'Блог — это раздел со статьями на сайте. Он входит в Medium вместе с пятью стартовыми статьями. Если ведёте канал или соцсети, анонс новой статьи можно отправлять в подключённые каналы автопубликацией. В Mini блога нет, его можно добавить позже переходом на Medium.',
      answers: [
        { text: 'Да, веду канал или соцсети', say: 'Пишу посты или статьи, веду канал или соцсети.', level: 2, adds: ['autopost'], why: 'вы пишете и ведёте канал: в Medium есть блог с пятью стартовыми статьями, а анонсы можно отправлять в каналы автопубликацией.' },
        { text: 'Хочу начать', say: 'Хочу начать писать посты или статьи.', level: 2, soft: true, why: 'вы хотите начать писать: блог входит в Medium.' },
        { text: 'Нет, это не моё', say: 'Посты и статьи не пишу.', level: 1 },
      ],
    },
    {
      q: 'Даёте ли вы клиентам упражнения или опросники между сессиями?',
      short: 'Материалы',
      impact: 'Интерактивные тесты, упражнения и практики можно разместить прямо на сайте. В Medium входят 1–3 интерактива из каталога, сверх них — отдельно, от пяти со скидкой. В Mini интерактивов нет.',
      answers: [
        { text: 'Да, один-два: тест или упражнение', say: 'Даю клиентам упражнения или опросники между сессиями, хочу один-два на сайте.', level: 2, why: 'в Medium входят 1–3 интерактива из каталога.' },
        { text: 'Да, хочу собрать подборку', say: 'Даю клиентам упражнения или опросники между сессиями, хочу собрать на сайте целую подборку.', level: 2, adds: ['toolkit'], why: 'в Medium входят 1–3 интерактива, остальные оплачиваются отдельно; от пяти — со скидкой.' },
        { text: 'Нет, пока не даю', say: 'Упражнения и опросники между сессиями пока не даю.', level: 1 },
      ],
    },
    {
      q: 'Как клиенты записываются к вам сейчас?',
      short: 'Запись на сессии',
      impact: 'Этот ответ не меняет тариф: он попадёт в ваше сообщение, когда вы решите обсудить сайт. Если у вас уже есть сервис записи, на сайте будет кнопка, которая ведёт в него; в Medium можно подключить и виджет сервиса. Сторонние сервисы оплачиваются отдельно.',
      answers: [
        { text: 'Через сервис записи', say: 'Клиенты записываются ко мне через сервис записи.', level: 1 },
        { text: 'Пишут в мессенджер, мы подбираем день и время', say: 'Клиенты пишут мне в мессенджер, и мы вместе подбираем день и время.', level: 1 },
        { text: 'Я только начинаю практику', say: 'Я только начинаю практику.', level: 1 },
      ],
    },
    {
      q: 'Проводите ли вы группы, курсы или интенсивы?',
      short: 'Курсы',
      impact: 'Для живых групп и интенсивов понадобится страница курса: программа, даты и заявка. В Medium входят до двух дополнительных страниц небольшого объёма. Закрытый доступ к урокам с личным кабинетом — отдельная разработка в тарифе Pro. Если курсов нет, ничего не добавится.',
      answers: [
        { text: 'Да, живые группы или интенсивы', say: 'Провожу живые группы или интенсивы.', level: 2, adds: ['page'], why: 'в Medium есть до двух дополнительных страниц, на них можно описать программу и принимать заявки.' },
        { text: 'Да, уроки в записи с доступом после оплаты', say: 'Есть курс: уроки в записи с доступом после оплаты.', level: 3, why: 'доступ к урокам после оплаты и личный кабинет — отдельная разработка в тарифе Pro. Готового модуля пока нет, обсудим вместе.' },
        { text: 'Пока только планирую', say: 'Курсы пока только планирую.', level: 2, soft: true, why: 'в Medium есть до двух дополнительных страниц, на одной из них можно описать будущую программу.' },
        { text: 'Нет, и не планирую', say: 'Групп и курсов у меня нет, и я их не планирую.', level: 1 },
      ],
    },
  ];

  function node(tag, className, text) {
    const element = document.createElement(tag);
    if (className) element.className = className;
    if (text !== undefined) element.textContent = text;
    return element;
  }

  function action(text, className, callback) {
    const button = node('button', className, text);
    button.type = 'button';
    button.addEventListener('click', callback);
    return button;
  }

  function create(options) {
    const { root, dialog } = options;
    if (!root || !dialog) return null;
    let config;
    try {
      config = JSON.parse(dialog.dataset.quizConfig || '');
    } catch {
      return null;
    }
    const tariffs = config.tariffs || {};
    const adds = config.adds || {};
    const content = dialog.querySelector('#gz-quiz-content');
    const controls = dialog.querySelector('#gz-quiz-controls');
    const hint = dialog.querySelector('#gz-quiz-hint');
    const hintText = dialog.querySelector('#gz-quiz-hint-text');
    const back = dialog.querySelector('#gz-quiz-back');
    const next = dialog.querySelector('#gz-quiz-next');
    const status = dialog.querySelector('#gz-quiz-status');
    const progress = dialog.querySelector('.gz-quiz-progress');
    const title = dialog.querySelector('#gz-quiz-title');
    const eyebrow = dialog.querySelector('.gz-quiz-eyebrow');
    const defaultEyebrow = eyebrow?.textContent || '';
    const defaultTitle = [...(title?.children || [])].map((part) => part.textContent);
    let step = 0;
    const answers = [];
    let hintOpen = false;
    let progressFrame = null;

    const chosen = (question, index) => question.answers[answers[index]];
    const discuss = options.discuss || ((text, opener) => {
      root.querySelector('#gz-contact')?.dispatchEvent(new CustomEvent('gz:contact-preset', { detail: { message: text } }));
      root.dispatchEvent(new CustomEvent('gz:open-dialog', { detail: { id: 'gz-contact-dialog', opener } }));
    });

    function evaluate() {
      let level = 1;
      let firm = 1;
      const picked = new Set();
      const picks = questions.map(chosen).filter(Boolean);
      picks.forEach((answer) => {
        level = Math.max(level, answer.level);
        if (!answer.soft) firm = Math.max(firm, answer.level);
        (answer.adds || []).forEach((id) => picked.add(id));
      });
      return {
        key: tariffOrder[level - 1],
        soft: level === 2 && firm < 2,
        adds: addOrder.filter((id) => picked.has(id) && adds[id]),
        reasons: picks.filter((answer) => answer.why && answer.level === level),
      };
    }

    back.addEventListener('click', () => {
      if (step < 1 || step >= questions.length) return;
      step -= 1;
      render();
    });
    next.addEventListener('click', () => {
      if (step >= questions.length || !Number.isInteger(answers[step])) return;
      step += 1;
      render();
    });
    hint.querySelector('summary').addEventListener('click', () => {
      hintOpen = !hintOpen;
    });
    root.addEventListener('gz:dialog-prepare', (event) => {
      if (event.target === dialog) render();
    });
    root.addEventListener('gz:dialog-open', (event) => {
      if (event.target === dialog) focus();
    });

    function setTitle(parts) {
      [...(title?.children || [])].forEach((part, index) => {
        part.textContent = parts[index] || '';
      });
      title?.classList.toggle('gz-quiz-title-inline', parts !== defaultTitle);
    }

    function focus() {
      if (!dialog.open) return;
      const heading = content.querySelector('h3') || title;
      if (!heading) return;
      heading.tabIndex = -1;
      heading.focus({ preventScroll: true });
      heading.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }

    function updateProgress() {
      const complete = step >= questions.length;
      const value = complete ? 100 : ((step + 0.5) / questions.length) * 100;
      progress.setAttribute('aria-valuenow', String(value));
      progress.setAttribute('aria-valuetext', complete ? 'Подбор завершён' : 'Вопрос ' + (step + 1) + ' из ' + questions.length);
      if (progressFrame !== null) window.cancelAnimationFrame(progressFrame);
      progressFrame = window.requestAnimationFrame(() => {
        progress.style.setProperty('--gz-quiz-progress', value + '%');
        progressFrame = null;
      });
    }

    function renderQuestion() {
      const question = questions[step];
      const heading = node('h3', 'gz-quiz-question', question.q);
      heading.id = 'gz-quiz-question';
      if (eyebrow) eyebrow.textContent = 'Вопрос ' + (step + 1) + ' из ' + questions.length;
      content.appendChild(heading);
      const list = node('div', 'gz-quiz-answers');
      list.setAttribute('role', 'radiogroup');
      list.setAttribute('aria-labelledby', heading.id);
      question.answers.forEach((answer, index) => {
        const label = node('label', 'gz-quiz-answer');
        const input = document.createElement('input');
        input.type = 'radio';
        input.name = 'gz-quiz-answer';
        input.value = String(index);
        input.checked = answers[step] === index;
        input.addEventListener('change', () => {
          if (!input.checked) return;
          answers[step] = index;
          next.disabled = false;
        });
        label.append(input, node('span', '', answer.text));
        list.appendChild(label);
      });
      content.appendChild(list);
      hintText.textContent = question.impact;
      hint.open = hintOpen;
      hint.dispatchEvent(new Event('gz-details-reset'));
      hint.hidden = false;
      status.textContent = 'Вопрос ' + (step + 1) + ' из ' + questions.length + ': ' + question.short;
    }

    function message() {
      const result = evaluate();
      const tariff = tariffs[result.key];
      const story = questions.map((question, index) => chosen(question, index)?.say).filter(Boolean).join(' ');
      const lines = ['Здравствуйте, Анастасия! Хочу обсудить создание сайта.', '', story, '', 'По итогам подбора мне подошёл бы тариф ' + tariff.badge + ' «' + tariff.title + '».'];
      if (result.soft) lines.push('Можно начать с Mini и перейти на Medium позже.');
      if (result.adds.length) {
        lines.push('', 'Хочу обсудить также:');
        result.adds.forEach((id) => lines.push('• ' + addCopy[id].phrase));
      }
      lines.push('', 'Давайте обсудим!');
      return lines.join('\n');
    }

    function group(text) {
      return node('h4', 'gz-quiz-group', text);
    }

    function renderResult() {
      const result = evaluate();
      const tariff = tariffs[result.key];
      const view = node('div', 'gz-quiz-result');
      if (eyebrow) eyebrow.textContent = 'Итог';
      setTitle(['Что я', 'рекомендую']);
      view.appendChild(node('p', 'gz-quiz-intro', 'Тариф подобран по вашим ответам. Детали обсудим вместе.'));

      view.appendChild(group('Рекомендуемый тариф'));
      const card = node('div', 'gz-quiz-tariff');
      card.append(node('span', 'gz-quiz-tariff-name', tariff.badge + ' · ' + tariff.title));
      if (tariff.price) card.appendChild(node('b', 'gz-quiz-tariff-price', tariff.price));
      view.appendChild(card);

      if (result.reasons.length) {
        const reason = node('div', 'gz-quiz-reason');
        reason.appendChild(node('b', '', 'Почему этот тариф:'));
        const list = node('ul', 'gz-quiz-why');
        result.reasons.forEach((answer) => list.appendChild(node('li', '', answer.why.charAt(0).toUpperCase() + answer.why.slice(1))));
        reason.appendChild(list);
        view.appendChild(reason);
      }
      if (result.soft) {
        view.appendChild(node('p', 'gz-quiz-reason', 'Если эти возможности пока не нужны, можно начать с Mini. При переходе на Medium без изменений дизайна оплачиваются только новые функции.'));
      }

      if (result.adds.length) {
        view.appendChild(group('Отдельно, сверх тарифа'));
        const list = node('div', 'gz-quiz-adds');
        result.adds.forEach((id) => {
          const row = node('div', 'gz-quiz-add');
          row.append(node('span', 'gz-quiz-add-title', adds[id].label));
          if (adds[id].price) row.appendChild(node('b', 'gz-quiz-add-price', adds[id].price));
          row.appendChild(node('p', 'gz-quiz-add-note', addCopy[id].note));
          list.appendChild(row);
        });
        view.appendChild(list);
      }

      const tariffsHere = root.querySelector('#gz-tariffs');
      if (tariffsHere || config.priceUrl) {
        const link = node('a', 'gz-inline-link gz-text-action', 'Посмотреть состав тарифов');
        if (tariffsHere) {
          link.href = '#gz-tariffs';
          link.addEventListener('click', (event) => {
            event.preventDefault();
            dialog.close();
            tariffsHere.scrollIntoView({ behavior: 'smooth', block: 'start' });
          });
        } else {
          link.href = config.priceUrl + '#gz-tariffs';
        }
        view.appendChild(link);
      }
      view.appendChild(node('p', 'gz-footnote', (config.annual ? 'Домен и хостинг — около ' + config.annual + ' в год, на ваше имя. ' : 'Домен и хостинг оплачиваются отдельно. ') + 'Сторонние сервисы оплачиваются отдельно. Предоплата 50%.'));

      const actions = node('div', 'gz-quiz-actions');
      const context = {
        dialog,
        action,
        discuss,
        message,
        get tariff() { return tariff; },
        edit: () => {
          step = 0;
          render();
        },
        restart: () => {
          step = 0;
          answers.length = 0;
          render();
        },
      };
      actions.append(...options.actions(context));
      view.appendChild(actions);
      content.appendChild(view);
      status.textContent = 'Результат: рекомендую тариф ' + tariff.badge;
    }

    function render() {
      controls.hidden = step >= questions.length;
      hint.hidden = true;
      back.disabled = step < 1;
      next.disabled = !Number.isInteger(answers[step]);
      updateProgress();
      content.replaceChildren();
      if (eyebrow) eyebrow.textContent = defaultEyebrow;
      setTitle(defaultTitle);
      if (step < questions.length) renderQuestion();
      else renderResult();
      focus();
    }

    return { render };
  }

  window.GdpsyQuiz = { questions, create };
})();
