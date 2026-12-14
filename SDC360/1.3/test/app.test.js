const test = require('node:test');
const assert = require('node:assert/strict');
const http = require('node:http');
const app = require('../app');

function request(server, path) {
  return new Promise((resolve, reject) => {
    const address = server.address();
    http.get({ host: '127.0.0.1', port: address.port, path }, (response) => {
      let body = '';
      response.setEncoding('utf8');
      response.on('data', (chunk) => { body += chunk; });
      response.on('end', () => resolve({ status: response.statusCode, body }));
    }).on('error', reject);
  });
}

test('home page renders assignment data and the Wordle interface', async (context) => {
  const server = app.listen(0);
  context.after(() => server.close());
  await new Promise((resolve) => server.once('listening', resolve));

  const response = await request(server, '/');
  assert.equal(response.status, 200);
  assert.match(response.body, /Just Another Wordle/);
  assert.match(response.body, /Jade Powell/);
  assert.match(response.body, /Favorite places/);
  assert.match(response.body, /Node\.js, Express, and EJS/);
});

test('answer bank is served as a static JSON asset', async (context) => {
  const server = app.listen(0);
  context.after(() => server.close());
  await new Promise((resolve) => server.once('listening', resolve));

  const response = await request(server, '/data/answer-bank.json');
  assert.equal(response.status, 200);
  const dictionary = JSON.parse(response.body);
  assert.ok(dictionary['5'].length > 100);
  assert.ok(dictionary['6'].length > 100);
  assert.ok(dictionary['7'].length > 100);
});

test('unknown routes return the themed 404 page', async (context) => {
  const server = app.listen(0);
  context.after(() => server.close());
  await new Promise((resolve) => server.once('listening', resolve));

  const response = await request(server, '/missing');
  assert.equal(response.status, 404);
  assert.match(response.body, /Page not found/);
});

test('the guess dictionary includes the answer bank and additional words in every mode', async (context) => {
  const server = app.listen(0);
  context.after(() => server.close());
  await new Promise((resolve) => server.once('listening', resolve));

  const response = await request(server, '/data/allowed-guesses.json');
  assert.equal(response.status, 200);
  const guesses = JSON.parse(response.body);
  const answers = require('../public/data/answer-bank.json');
  for (const length of [5, 6, 7]) {
    const allowed = new Set(guesses[length]);
    assert.ok(allowed.size > answers[length].length);
    assert.ok(answers[length].every((word) => allowed.has(word)));
    assert.ok(!allowed.has('zzzzz'));
  }
  assert.ok(['nymph', 'waltz', 'album'].every((word) => guesses[5].includes(word)));
});
