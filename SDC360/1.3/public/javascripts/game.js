/* SDC360 Assignment 1.3 — Jade Powell
   Browser-side game logic for the Express/EJS edition of Just Another Wordle. */

(() => {
  'use strict';

  const KEY_ROWS = ['QWERTYUIOP', 'ASDFGHJKL', 'ZXCVBNM'];
  const epoch = new Date(2024, 0, 1);
  const state = {
    length: 5,
    guesses: [],
    current: '',
    answerBank: null,
    allowedGuesses: null,
    answer: '',
    finished: false
  };

  const board = document.getElementById('board');
  const keyboard = document.getElementById('keyboard');
  const message = document.getElementById('message');
  const chooser = document.getElementById('chooser');
  const modeLabel = document.getElementById('mode-label');
  const dateLabel = document.getElementById('date-label');
  const today = new Date();

  const iso = (date) => [
    date.getFullYear(),
    String(date.getMonth() + 1).padStart(2, '0'),
    String(date.getDate()).padStart(2, '0')
  ].join('-');

  const hash = (value) => {
    let result = 2166136261;
    for (const character of value) {
      result ^= character.charCodeAt(0);
      result = Math.imul(result, 16777619);
    }
    return result >>> 0;
  };

  const score = (guess, answer) => {
    const marks = Array(answer.length).fill('absent');
    const remaining = {};
    [...answer].forEach((letter, index) => {
      if (guess[index] === letter) marks[index] = 'correct';
      else remaining[letter] = (remaining[letter] || 0) + 1;
    });
    [...guess].forEach((letter, index) => {
      if (marks[index] !== 'correct' && remaining[letter]) {
        marks[index] = 'present';
        remaining[letter] -= 1;
      }
    });
    return marks;
  };

  const storageKey = () => `jaw:sdc360:${iso(today)}:${state.length}`;

  function chooseAnswer() {
    const words = state.answerBank[String(state.length)];
    state.answer = words[hash(`${iso(today)}:${state.length}:jaw-v2`) % words.length];
  }

  function loadPuzzle() {
    chooseAnswer();
    try {
      const saved = JSON.parse(localStorage.getItem(storageKey()) || '[]');
      state.guesses = saved.filter((word) => typeof word === 'string' && word.length === state.length).slice(0, 6);
    } catch {
      state.guesses = [];
    }
    state.current = '';
    state.finished = state.guesses.includes(state.answer) || state.guesses.length === 6;
    modeLabel.textContent = `Classic · ${state.length} letters`;
    board.style.setProperty('--cols', state.length);
    dateLabel.textContent = today.toLocaleDateString(undefined, { month: 'short', day: 'numeric', year: 'numeric' });
    render();
  }

  function savePuzzle() {
    localStorage.setItem(storageKey(), JSON.stringify(state.guesses));
  }

  function renderBoard() {
    board.replaceChildren();
    for (let row = 0; row < 6; row += 1) {
      const word = state.guesses[row] || (row === state.guesses.length ? state.current : '');
      const marks = state.guesses[row] ? score(state.guesses[row], state.answer) : [];
      for (let column = 0; column < state.length; column += 1) {
        const tile = document.createElement('div');
        tile.className = ['tile', marks[column] || '', word[column] ? 'filled' : ''].filter(Boolean).join(' ');
        tile.textContent = word[column]?.toUpperCase() || '';
        board.append(tile);
      }
    }
  }

  function keyStatuses() {
    const statuses = {};
    state.guesses.forEach((guess) => {
      score(guess, state.answer).forEach((mark, index) => {
        const letter = guess[index];
        if (mark === 'correct' || !statuses[letter] || statuses[letter] === 'absent') statuses[letter] = mark;
      });
    });
    return statuses;
  }

  function renderKeyboard() {
    keyboard.replaceChildren();
    const statuses = keyStatuses();
    KEY_ROWS.forEach((letters, rowIndex) => {
      const row = document.createElement('div');
      row.className = 'key-row';
      if (rowIndex === 2) row.append(makeKey('Enter', 'ENTER', 'wide'));
      [...letters].forEach((letter) => row.append(makeKey(letter, letter, statuses[letter.toLowerCase()] || '')));
      if (rowIndex === 2) row.append(makeKey('⌫', 'BACK', 'wide'));
      keyboard.append(row);
    });
  }

  function makeKey(label, value, className) {
    const button = document.createElement('button');
    button.type = 'button';
    button.textContent = label;
    button.className = className;
    button.addEventListener('click', () => press(value));
    return button;
  }

  function setMessage(text) {
    message.textContent = text || '\u00a0';
  }

  function render() {
    renderBoard();
    renderKeyboard();
    if (state.finished) {
      const won = state.guesses.includes(state.answer);
      setMessage(won ? `Beautiful. Solved in ${state.guesses.length}/6.` : `The word was ${state.answer.toUpperCase()}.`);
    } else {
      setMessage('');
    }
  }

  function press(key) {
    if (!state.allowedGuesses || state.finished) return;
    if (key === 'BACK') {
      state.current = state.current.slice(0, -1);
      renderBoard();
      return;
    }
    if (key === 'ENTER') {
      submitGuess();
      return;
    }
    if (/^[A-Z]$/.test(key) && state.current.length < state.length) {
      state.current += key.toLowerCase();
      renderBoard();
    }
  }

  function submitGuess() {
    if (state.current.length !== state.length) {
      setMessage('Not enough letters');
      return;
    }
    if (!state.allowedGuesses[state.length].has(state.current)) {
      setMessage('Not in the game dictionary');
      return;
    }
    state.guesses.push(state.current);
    state.current = '';
    state.finished = state.guesses.includes(state.answer) || state.guesses.length === 6;
    savePuzzle();
    render();
  }

  function resetPuzzle() {
    localStorage.removeItem(storageKey());
    state.guesses = [];
    state.current = '';
    state.finished = false;
    chooser.hidden = true;
    render();
  }

  function showPanel(panelId) {
    document.querySelectorAll('.assignment-panel').forEach((panel) => { panel.hidden = true; });
    document.getElementById(panelId).hidden = false;
  }

  document.getElementById('menu-button').addEventListener('click', () => { chooser.hidden = !chooser.hidden; });
  document.getElementById('new-game-button').addEventListener('click', resetPuzzle);
  document.getElementById('info-button').addEventListener('click', () => showPanel('assignment-panel'));
  document.getElementById('help-button').addEventListener('click', () => showPanel('help-panel'));
  document.getElementById('close-info').addEventListener('click', () => { document.getElementById('assignment-panel').hidden = true; });
  document.getElementById('close-help').addEventListener('click', () => { document.getElementById('help-panel').hidden = true; });

  document.getElementById('length-buttons').addEventListener('click', (event) => {
    const button = event.target.closest('[data-length]');
    if (!button || !state.allowedGuesses) return;
    state.length = Number(button.dataset.length);
    document.querySelectorAll('[data-length]').forEach((item) => item.classList.toggle('active', item === button));
    chooser.hidden = true;
    loadPuzzle();
  });

  window.addEventListener('keydown', (event) => {
    if (event.key === 'Enter') press('ENTER');
    else if (event.key === 'Backspace') press('BACK');
    else press(event.key.toUpperCase());
  });

  async function readWordList(path) {
    const response = await fetch(path);
    if (!response.ok) throw new Error(`Dictionary request failed with ${response.status}`);
    return response.json();
  }

  Promise.all([
    readWordList('/data/answer-bank.json'),
    readWordList('/data/allowed-guesses.json')
  ])
    .then(([answerBank, allowedGuesses]) => {
      state.answerBank = answerBank;
      state.allowedGuesses = Object.fromEntries(Object.entries(allowedGuesses).map(
        ([length, words]) => [length, new Set(words)]
      ));
      loadPuzzle();
    })
    .catch((error) => {
      console.error(error);
      setMessage('The game dictionary could not be loaded.');
    });
})();
