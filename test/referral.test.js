import {test} from 'node:test';
import assert from 'node:assert/strict';
import {spawn} from 'node:child_process';
import {createServer} from 'node:net';
import {mkdtemp,rm} from 'node:fs/promises';
import {tmpdir} from 'node:os';
import {join,resolve} from 'node:path';

async function availablePort() {
  const server = createServer();
  await new Promise((ok, fail) => server.listen(0, '127.0.0.1', ok).once('error', fail));
  const {port} = server.address();
  await new Promise((ok, fail) => server.close(error => error ? fail(error) : ok()));
  return port;
}

async function startApp(t) {
  const dir = await mkdtemp(join(tmpdir(), 'souqna-referral-'));
  const port = await availablePort();
  const adminToken = 'test-admin-token-123456789';
  const child = spawn(process.execPath, [resolve('server.js')], {
    cwd: process.cwd(),
    env: {...process.env, HOST: '127.0.0.1', PORT: String(port), ADMIN_TOKEN: adminToken, DB_PATH: join(dir, 'test.sqlite')},
    stdio: ['ignore', 'pipe', 'pipe']
  });
  let logs = '';
  child.stdout.on('data', chunk => { logs += chunk; });
  child.stderr.on('data', chunk => { logs += chunk; });
  const base = `http://127.0.0.1:${port}`;
  const ready = new Promise((ok, fail) => {
    const timer = setTimeout(() => fail(new Error(`server startup timed out: ${logs}`)), 8000);
    const check = () => {
      if (logs.includes('Souqna listening')) { clearTimeout(timer); ok(); }
      else if (child.exitCode !== null) { clearTimeout(timer); fail(new Error(`server exited: ${logs}`)); }
    };
    child.stdout.on('data', check);
    child.stderr.on('data', check);
    child.once('exit', check);
  });
  t.after(async () => {
    child.kill('SIGTERM');
    await new Promise(resolveExit => {
      if (child.exitCode !== null) return resolveExit();
      child.once('exit', resolveExit);
      setTimeout(() => { child.kill('SIGKILL'); resolveExit(); }, 1500).unref();
    });
    await rm(dir, {recursive: true, force: true});
  });
  await ready;
  return {base, adminToken};
}

async function json(response) {
  return response.json();
}

async function submit(base, title, phone, referral = '') {
  return fetch(`${base}/api/ads`, {
    method: 'POST',
    headers: {'content-type': 'application/json'},
    body: JSON.stringify({title, description: 'حالة جيدة ومعلومات واضحة', price: 25000, category: 'سيارات و مركبات', wilaya: 'تلمسان', phone, images: [], consent: true, referral})
  });
}

test('seller follow-up token and approved referral counts work end to end', async t => {
  const {base, adminToken} = await startApp(t);
  const ownerResponse = await submit(base, 'سيارة إحالة البائع الأول', '0550123456');
  assert.equal(ownerResponse.status, 201);
  const owner = await json(ownerResponse);
  assert.equal((await json(await fetch(`${base}/api/submission-status?token=${owner.trackingToken}`))).status, 'pending');

  const selfReferral = await submit(base, 'إعلان إحالة ذاتية مختلف', '0550123456', owner.referralCode);
  assert.equal(selfReferral.status, 400);

  const referredResponse = await submit(base, 'سيارة البائع المحال الثاني', '0660123456', owner.referralCode);
  assert.equal(referredResponse.status, 201);
  const referred = await json(referredResponse);
  let stats = await json(await fetch(`${base}/api/referral-stats?code=${owner.referralCode}`));
  assert.deepEqual(stats, {total: 1, approved: 0, pending: 1, rejected: 0});

  const queue = await json(await fetch(`${base}/api/admin/queue`, {headers: {'x-admin-token': adminToken}}));
  for (const ad of queue.ads) {
    const response = await fetch(`${base}/api/admin/action`, {
      method: 'POST',
      headers: {'content-type': 'application/json', 'x-admin-token': adminToken},
      body: JSON.stringify({kind: 'ad', id: ad.id, status: 'approved'})
    });
    assert.equal(response.status, 200);
  }

  assert.equal((await json(await fetch(`${base}/api/submission-status?token=${owner.trackingToken}`))).status, 'approved');
  assert.equal((await json(await fetch(`${base}/api/submission-status?token=${referred.trackingToken}`))).status, 'approved');
  stats = await json(await fetch(`${base}/api/referral-stats?code=${owner.referralCode}`));
  assert.deepEqual(stats, {total: 1, approved: 1, pending: 0, rejected: 0});
  assert.equal((await fetch(`${base}/followup`)).status, 200);
});
