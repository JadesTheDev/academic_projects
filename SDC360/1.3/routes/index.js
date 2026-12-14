// SDC360 Assignment 1.3
// Student: Jade Powell

const express = require('express');
const router = express.Router();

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
