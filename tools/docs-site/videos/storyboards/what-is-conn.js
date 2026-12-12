/* What is conn? A client on the phone, a server you have not touched in months, and one command. */
boot({
  scenes: [
    { d: 5.2, draw(t) {
      brandMark(640, 230, 2.2, { p: P(t, .2, 1.0, E.lin) });
      heading('Meet conn.', 640, 420, t, .9, { size: 92 });
      text('every SSH connection under a short alias, in one Bash file', 640, 492, { font: F.hand(40), align: 'center', c: C.ink2, p: P(t, 1.8, 3.0, E.lin) });
    } },
    { d: 8.4, draw(t) {
      phone(150, 250, 1.4, { p: P(t, .1, .5) });
      bubble(220, 80, 330, 90, { p: P(t, .5, .9), tail: [180, 180], text: ['“Our site is down!”', '— a client, 09:02'], size: 28 });
      person(640, 270, 1.0, { p: P(t, .8, 1.3), laptop: true, hair: 'short', shirt: C.lime, mood: t > 2.4 ? 'worried' : 'flat', sweat: t > 3.0 });
      const notes = ['which server was it?', 'user deploy? or root?', 'port 22? 2222?', 'through the bastion?', 'which key?'];
      notes.forEach((l, i) => note(860 + (i % 2) * 40, 70 + i * 96, 330, 74, [l], { p: P(t, 1.6 + i * .45, 2.0 + i * .45), rot: (i % 2 ? .04 : -.03), fill: [C.amberSoft, C.pinkSoft, C.cyanSoft][i % 3], size: 30 }));
      caption('A server you haven’t touched in months. Now it’s urgent.', t, .9, 8.4, { hl: 'Now it’s urgent.' });
    } },
    { d: 9.0, draw(t) {
      terminal(60, 100, 740, 330, { p: P(t, .1, .5), size: 18, title: 'conn', chars: typed(t, .6, 26) + (t > 2.8 ? (t - 2.8) * 30 : 0), lines: [
        { c: 'conn to acme-prod', p: '~ $' }, { o: 'Connecting to acme-prod...', col: C.limeB }, { o: '  deploy@10.0.4.12:2222 via bastion', col: C.termDim }, { o: '  ✓ Password copied to clipboard!', col: '#86EFAC' }, { o: 'deploy@acme-prod:/var/www/acme$', col: C.limeB } ] });
      server(930, 150, 200, 230, { p: P(t, 2.6, 3.2), mood: 'happy' });
      arrow(810, 270, 910, 270, { p: P(t, 3.0, 3.5), bend: -.15 });
      text('right user, port, key, jump host —', 1030, 440, { font: F.hand(30), align: 'center', p: P(t, 4.2, 4.9, E.lin) });
      text('and straight into the folder', 1030, 480, { font: F.hand(30), align: 'center', c: C.ink2, p: P(t, 4.6, 5.3, E.lin) });
      caption('Saved once, months ago. Today: conn to acme-prod.', t, .9, 9.0, { hl: 'conn to acme-prod.' });
    } },
    { d: 8.0, draw(t) {
      terminal(60, 130, 1160, 210, { p: P(t, .1, .5), size: 17, title: 'conn list', chars: 2000 * P(t, .5, 2.5, E.lin), lines: [
        { c: 'conn list', p: '~ $' },
        { o: '│ # │ Alias      │ User   │ Host             │ Port │ Folder           │', col: '#F2F4F1' },
        { o: '│ 1 │ acme-prod  │ deploy │ 10.0.4.12        │ 2222 │ /var/www/acme    │', col: C.termText },
        { o: '│ 2 │ bastion    │ ops    │ bastion.acme.dev │ 22   │                  │', col: C.termText },
        { o: '│ 3 │ blog       │ forge  │ 203.0.113.40     │ 22   │ /home/forge/blog │', col: C.termText } ] });
      text('a wizard, or one line with every option', 640, 450, { font: F.hand(34), align: 'center', p: P(t, 2.6, 3.4, E.lin) });
      text('aliases complete in bash and zsh', 640, 495, { font: F.hand(32), align: 'center', c: C.ink2, p: P(t, 3.2, 4.0, E.lin) });
      caption('Every server you look after, in one table.', t, .9, 8.0, { hl: 'in one table.' });
    } },
    { d: 8.6, draw(t) {
      key(230, 220, 1.4, { p: P(t, .1, .6), fill: C.lime });
      text('keys first', 230, 330, { font: F.title(40, 800), align: 'center', p: P(t, .5, 1.0) });
      text('conn key create · public · reset', 230, 375, { font: F.mono(17), align: 'center', c: C.muted, p: P(t, 1.0, 1.6, E.lin) });
      safe(680, 260, .9, { p: P(t, 1.6, 2.2), label: 'OS secret store' });
      text('Keychain · libsecret · pass', 680, 450, { font: F.hand(30), align: 'center', c: C.ink2, p: P(t, 2.4, 3.2, E.lin) });
      doc(950, 150, 290, 220, { p: P(t, 3.2, 3.7), title: '~/.ssh_connections.conf', lines: 5 });
      cross(1095, 260, 1.4, { p: P(t, 4.2, 4.6), c: C.red });
      text('no password in the file', 1095, 420, { font: F.hand(32), align: 'center', p: P(t, 4.4, 5.2, E.lin) });
      caption('Keys first. A password, if you must, lives in the OS secret store.', t, .9, 8.6, { hl: 'OS secret store.', size: 30 });
    } },
    { d: 7.2, draw(t) {
      const cols = [['one Bash file', () => doc(180, 160, 140, 180, { p: P(t, .2, .7), title: 'conn', lines: 7 }), 'read it before you trust it'], ['nothing in the cloud', () => cloud(640, 250, .9, { p: P(t, .6, 1.1), label: 'sync', font: F.hand(30) }), 'your servers stay on your laptop'], ['safe updates', () => shield(1030, 250, .9, { p: P(t, 1.0, 1.5) }), 'checked before it replaces itself']];
      cols.forEach(([h, draw, sub], i) => { draw(); text(h, 250 + i * 390, 420, { font: F.title(32, 800), align: 'center', p: P(t, .5 + i * .4, 1.0 + i * .4) }); text(sub, 250 + i * 390, 465, { font: F.hand(30), align: 'center', c: C.ink2, p: P(t, .9 + i * .4, 1.6 + i * .4, E.lin) }); });
      if (t > 1.2) cross(640, 250, 2.4, { p: P(t, 1.2, 1.7) });
      caption('One file, no account, no cloud. On macOS and Linux.', t, .9, 7.2, { hl: 'no cloud.' });
    } },
    { d: 5.6, draw(t) { endCard(t, 'SSH connections, one command.', 'free and open source · zero dependencies · MIT', { size: 54, ul: 'one command.' }); } },
  ],
});
