// SDC360 Assignment 1.3
// Student: Jade Powell

const express = require('express');
const englishWords = require('an-array-of-english-words');
const answerBank = require('../public/data/answer-bank.json');
const router = express.Router();

const allowedGuesses = Object.fromEntries([5, 6, 7].map((length) => [
  length,
  [...new Set([...answerBank[length], ...englishWords.filter(
    (word) => word.length === length && /^[a-z]+$/.test(word)
  )])]
]));

router.get('/data/allowed-guesses.json', (req, res) => {
  res.json(allowedGuesses);
});

router.get('/', (req, res) => {
  res.render('index', {
    title: 'Just Another Wordle',
    studentName: 'Jade Powell',
    favoritePlaces: [
      'The mountains on a cold, clear night',
      'A quiet library surrounded by books',
      'Home with CoffeeBean and Mocha'
    ]
  });
});

module.exports = router;
