// SDC360 Assignment 1.3
// Student: Jade Powell

const express = require('express');
const path = require('path');
const indexRouter = require('./routes/index');

const app = express();

app.set('views', path.join(__dirname, 'views'));
app.set('view engine', 'ejs');

app.use(express.json());
app.use(express.urlencoded({ extended: false }));
app.use(express.static(path.join(__dirname, 'public')));
app.use('/', indexRouter);

app.use((req, res) => {
  res.status(404).render('error', {
    title: 'Page not found',
    message: 'That page wandered out of the dictionary.'
  });
});

module.exports = app;
