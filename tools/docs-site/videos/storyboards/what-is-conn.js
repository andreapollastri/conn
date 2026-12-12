/* What is conn? The main explainer (home page). */
boot({
  scenes: [
    { d: 5.4, draw(t) {
      brandMark(640, 240, 2.3, { p: P(t, .2, 1.1, E.lin) });
      heading('Meet conn.', 640, 430, t, 1.0, { size: 92 });
      text('every SSH connection under a short alias, in one Bash file', 640, 500, { font: F.hand(42), align: 'center', c: C.ink2, p: P(t, 1.9, 3.0, E.lin) });
      sparkle(470, 190, 1, { p: P(t, 1.4, 1.8) }); sparkle(820, 300, .8, { p: P(t, 1.6, 2.0) });
    } },
    { d: 8.0, draw(t) {
      person(200, 260, 1.05, { p: P(t, .1, .6), laptop: true, hair: 'short', shirt: C.lime, mood: t > 3.2 ? 'worried' : 'flat', sweat: t > 3.8 });
      const notes = ['ssh -p 2222 deploy@10.0.4.12', 'ssh -J bastion deploy@prod…', 'which key was it?', 'the password is… where?', 'cd /var/www/…'];
      notes.forEach((l, i) => { const x = 520 + (i % 2) * 330, y = 130 + i * 76; shape(SH.rect(x, y - 30, 320, 52, 6, 3), { p: P(t, .5 + i * .4, .9 + i * .4), fill: [C.amberSoft, C.pinkSoft, C.cyanSoft][i % 3], w: 2.4 }); text(l, x + 14, y + 4, { font: i < 2 ? F.mono(17, 700) : F.hand(30), p: P(t, .7 + i * .4, 1.2 + i * .4, E.lin) }); });
      caption('Hosts, users, ports, keys, jump hosts: too much to remember.', t, 1.0, 8.0, { hl: 'too much to remember.', size: 30 });
    } },
    { d: 9.0, draw(t) {
      terminal(60, 100, 700, 300, { p: P(t, .1, .5), size: 18, title: 'conn', chars: typed(t, .6, 30) + (t > 3.6 ? (t - 3.6) * 40 : 0), lines: [
        { c: 'conn add production deploy@prod.example.com --jump bastion', p: '~ $' }, { o: 'Connection \'production\' added successfully!', ok: 1 },
        { c: 'conn to production', p: '~ $' }, { o: 'Connecting to production...', col: C.limeB }, { o: 'deploy@prod:/var/www/myapp$', col: C.limeB } ] });
      server(900, 160, 200, 230, { p: P(t, 3.6, 4.2), mood: 'happy' });
      arrow(770, 300, 880, 300, { p: P(t, 4.6, 5.2), bend: -.15 });
      text('straight into the folder', 1000, 450, { font: F.hand(32), align: 'center', p: P(t, 5.4, 6.2, E.lin) });
      caption('Save it once. Then: conn to production.', t, 1.0, 9.0, { hl: 'conn to production.' });
    } },
    { d: 8.6, draw(t) {
      key(220, 220, 1.4, { p: P(t, .1, .6), fill: C.lime });
      text('keys first', 220, 330, { font: F.title(40, 800), align: 'center', p: P(t, .5, 1.0) });
      text('conn key create · public · reset', 220, 380, { font: F.mono(17), align: 'center', c: C.muted, p: P(t, 1.0, 1.6, E.lin) });
      safe(680, 260, .9, { p: P(t, 1.6, 2.2), label: 'OS secret store' });
      text('macOS Keychain · libsecret · pass', 680, 450, { font: F.hand(30), align: 'center', c: C.ink2, p: P(t, 2.4, 3.2, E.lin) });
      doc(930, 150, 300, 220, { p: P(t, 3.2, 3.7), title: '~/.ssh_connections.conf', lines: 5 });
      cross(1080, 260, 1.4, { p: P(t, 4.2, 4.6), c: C.red });
      text('no password in the file', 1080, 420, { font: F.hand(32), align: 'center', p: P(t, 4.4, 5.2, E.lin) });
      caption('Keys first, passwords if you must: in the secret store, never in the file.', t, 1.0, 8.6, { hl: 'never in the file.', size: 28 });
    } },
    { d: 7.6, draw(t) {
      doc(110, 110, 320, 400, { p: P(t, .1, .6), title: 'conn (Bash)', lines: 15 });
      magnifier(380, 360, 1.2, { p: P(t, .8, 1.3) });
      const it = ['one file you can read', 'zero dependencies', 'self-update, checked before it replaces itself', 'bash and zsh completion', 'ProxyJump & identity files'];
      it.forEach((l, i) => { check(560, 182 + i * 72, .7, { p: P(t, 1.2 + i * .4, 1.5 + i * .4) }); text(l, 590, 194 + i * 72, { font: F.hand(36), p: P(t, 1.3 + i * .4, 1.9 + i * .4, E.lin) }); });
      caption('A Bash script you can read, on macOS and Linux.', t, 1.0, 7.6, { hl: 'you can read' });
    } },
    { d: 6.0, draw(t) { endCard(t, 'SSH connections, one command.', 'free and open source · zero dependencies · MIT', { size: 54, ul: 'one command.' }); } },
  ],
});
