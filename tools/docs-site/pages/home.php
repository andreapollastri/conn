<?php

$faq = [
    ['Is conn free?', 'Yes. conn is open source under the MIT license: one Bash file, no dependencies beyond OpenSSH and a clipboard tool.'],
    ['Where are my passwords kept?', 'Never in the connections file. In the macOS Keychain, in libsecret (<code>secret-tool</code>) or in <code>pass</code> — or, as a last resort, in <code>~/.ssh_connections.secrets</code> with mode 600. <code>conn info</code> says whether one is saved and never prints it; <code>conn to</code> copies it to the clipboard for the password prompt. Keys are better: <code>conn key create</code> makes one.'],
    ['Does it replace ~/.ssh/config?', 'It sits next to it. conn keeps its servers in <code>~/.ssh_connections.conf</code> and calls <code>ssh</code> with the port, the identity file and the ProxyJump you saved — your <code>~/.ssh/config</code> still applies.'],
    ['Which systems?', 'macOS and Linux, with Bash 3.2 or newer — the Bash that ships with macOS is fine. Windows only through WSL or Git Bash, without the Credential Manager.'],
    ['How does it stay up to date?', '<code>conn update</code> downloads the latest commit, checks it with <code>bash -n</code>, keeps the previous copy as a backup and restores it if anything is wrong. <code>conn to</code> tells you, at most once a day, when there is a new version.'],
];

return [
    'path' => '/',
    'title' => 'conn — SSH connections, one command',
    'seo_title' => 'conn — SSH connections by alias, from one Bash script',
    'description' => 'conn is an open-source, single-file Bash CLI for SSH: servers by alias, keys, ProxyJump, a remote folder to land in, and passwords in the OS keychain — then conn to production.',
    'layout' => 'home',
    'og' => ['title' => 'SSH connections, {one command.}', 'kicker' => 'One Bash script for every server'],
    'faq' => $faq,
    'body' => function () use ($faq) { ?>

<section class="hero">
  <div class="wrap hero-in">
    <a class="pill" href="/docs/self-update/"><b>main</b><span>Self-updating, shell completion, passwords in the keychain</span><?= icon('arrow') ?></a>
    <h1>SSH connections,<span class="line2"><span class="mark draw">one command.</span></span></h1>
    <p class="lede">conn keeps <strong>every server under a short alias</strong> — user, host, port, the key, the jump host, the folder to land in — and opens it with <strong><code>conn to production</code></strong>. Passwords stay in the <strong>OS keychain</strong>, never in a file. One Bash script, nothing else to install.</p>
    <div class="hero-cta">
      <a class="btn btn-primary" href="/docs/installation/">Install conn <?= icon('arrow') ?></a>
      <a class="btn btn-ghost" href="#session"><?= icon('play') ?> Watch a session</a>
    </div>
    <div class="install-wrap">
      <?= install(INSTALL, 'install-hero') ?>
      <div class="install-note hand" aria-hidden="true">then conn add<?= scribble(3) ?></div>
    </div>
    <p class="tagline">Add a server. <strong>Give it a name. Never type it again.</strong></p>
  </div>

  <div class="wrap">
    <div class="showcase reveal" id="session">
      <?= term([
          ['c' => 'conn add production deploy@prod.example.com:22 --folder /var/www/myapp --jump bastion'],
          ['o' => [['✓ Connection \'production\' added successfully!', 'ok']], 'd' => 400],
          ['c' => 'conn list'],
          ['o' => [['┌─────┬────────────┬────────┬──────────────────┬──────┬──────────────────┬───────┐', 'cyan']], 'd' => 200],
          ['o' => [['│   # │ Alias      │ User   │ Host             │ Port │ Folder           │ Notes │', 'hl']], 'd' => 80],
          ['o' => [['├─────┼────────────┼────────┼──────────────────┼──────┼──────────────────┼───────┤', 'cyan']], 'd' => 80],
          ['o' => [['│   ', 'cyan'], ['1', 'ok'], [' │ bastion    │ ops    │ bastion.example… │ 22   │                  │ 🔐    │', 'dim']], 'd' => 120],
          ['o' => [['│   ', 'cyan'], ['2', 'ok'], [' │ production │ deploy │ prod.example.com │ 22   │ /var/www/myapp   │ 📂 ↪  │', 'dim']], 'd' => 120],
          ['o' => [['│   ', 'cyan'], ['3', 'ok'], [' │ staging    │ deploy │ 10.0.4.12        │ 2222 │ /var/www/staging │ 🔑 📂 │', 'dim']], 'd' => 120],
          ['o' => [['└─────┴────────────┴────────┴──────────────────┴──────┴──────────────────┴───────┘', 'cyan']], 'd' => 80],
          ['wait' => 400],
          ['c' => 'conn to staging'],
          ['o' => [['Connecting to staging...', 'ok']], 'd' => 300],
          ['o' => '  deploy@10.0.4.12:2222', 'd' => 120],
          ['o' => [['  📂 /var/www/staging', 'warn']], 'd' => 120],
          ['o' => [['  ✓ Password copied to clipboard!', 'ok']], 'd' => 300],
          ['o' => [['deploy@staging:/var/www/staging$ ', 'lime'], ['▍', 'hl']], 'd' => 600],
      ], ['title' => 'conn — a session', 'prompt' => '~$']) ?>
      <div class="annot annot-l" aria-hidden="true">the real output, replayed<?= scribble(2) ?></div>
    </div>
    <div class="agents">
      Works with
      <ul><li>macOS</li><li>Linux</li><li>Bash 3.2+</li><li>zsh completion</li><li>Keychain</li><li>libsecret</li><li>pass</li><li>ProxyJump</li></ul>
    </div>
  </div>
</section>


<section class="section section-alt">
  <div class="wrap">
    <div class="section-head reveal">
      <span class="eyebrow">Why</span>
      <h2>You know the name of the server,<br>not its address.</h2>
      <p>Production, staging, the bastion, the customer’s box on port 2222 that only takes a key: the addresses live in a note somewhere, the passwords somewhere else. conn keeps them in one place on your machine, and turns each one into a word.</p>
    </div>
    <div class="trio">
      <div class="card reveal">
        <div class="was">“what was the IP of staging?”</div>
        <h3>An alias for each</h3>
        <p>User, host, port, identity file, jump host and folder, saved once — with a wizard or in one line.</p>
      </div>
      <div class="card reveal">
        <div class="was">“where did I put that password?”</div>
        <h3>In the keychain</h3>
        <p>The macOS Keychain, libsecret or pass. Copied to the clipboard when you connect, never printed, never in the connections file.</p>
      </div>
      <div class="card reveal">
        <div class="was">“which folder was the app in?”</div>
        <h3>Straight to work</h3>
        <p>conn opens the session in the folder you saved, through the bastion you saved, with the key you saved.</p>
      </div>
    </div>
  </div>
</section>

<?= mk_videos(['Watch', 'conn, <span class="mark">in a minute</span>', 'A hand-drawn explainer, then the real commands in a terminal. Sound on.'], ['what-is-conn', 'demo-terminal']) ?>

<section class="section">
  <div class="wrap">
    <div class="feature">
      <div class="feature-text reveal">
        <span class="eyebrow">01 — Keys</span>
        <h2>Keys first, passwords if you must</h2>
        <p>Before every session conn checks that you have a key pair, and makes one with a single command — ed25519, or RSA 4096 if a server is old. A stored password is a convenience for the servers that still ask for one.</p>
        <ul class="ticks">
          <li><code>conn key create</code> — a new ed25519 pair, passphrase prompted</li>
          <li><code>conn key public</code> — ready to paste into authorized_keys</li>
          <li><code>conn reset &lt;alias&gt;</code> — when a host key changed</li>
        </ul>
        <a class="more" href="/docs/usage/">Usage <?= icon('arrow') ?></a>
      </div>
      <div class="feature-media reveal">
        <?= term([
            ['c' => 'conn key create'],
            ['o' => [['Generating public/private ed25519 key pair.', 'dim']], 'd' => 400],
            ['o' => [['Your identification has been saved in ~/.ssh/id_ed25519', 'dim']], 'd' => 200],
            ['c' => 'conn key public'],
            ['o' => [['ssh-ed25519 AAAAC3NzaC1lZDI1NTE5AAAAIFh3… andrea@macbook', 'lime']], 'd' => 400],
            ['c' => 'conn reset production'],
            ['o' => [['# Host prod.example.com found: line 14', 'dim']], 'd' => 300],
            ['o' => [['✓ SSH host key reset for \'production\'!', 'ok']], 'd' => 300],
        ], ['title' => 'conn — keys', 'prompt' => '~$']) ?>
      </div>
    </div>
  </div>
</section>

<section class="section section-alt">
  <div class="wrap">
    <div class="feature flip">
      <div class="feature-text reveal">
        <span class="eyebrow">02 — One file</span>
        <h2>A Bash script you can read</h2>
        <p>conn is one file in <code>/usr/local/bin</code>. The servers live in <code>~/.ssh_connections.conf</code>, one line each, seven fields. It updates itself from GitHub, checks the download before it replaces anything, and completes aliases in bash and zsh.</p>
        <ul class="ticks">
          <li><code>conn update</code> — checked with <code>bash -n</code>, backed up, restored on failure</li>
          <li><code>conn completion zsh</code> — aliases on Tab</li>
          <li>Old configs migrate by themselves, passwords to the keychain</li>
        </ul>
        <a class="more" href="/docs/configuration/">Configuration <?= icon('arrow') ?></a>
      </div>
      <div class="feature-media reveal">
        <?= code("# ~/.ssh_connections.conf — alias|user|host|port|folder|identity|proxyjump\nbastion|ops|bastion.example.com|22||~/.ssh/id_ed25519|\nproduction|deploy|prod.example.com|22|/var/www/myapp||bastion\nstaging|deploy|10.0.4.12|2222|/var/www/staging||", 'text', '~/.ssh_connections.conf') ?>
      </div>
    </div>
  </div>
</section>

<section class="section">
  <div class="wrap">
    <div class="section-head reveal">
      <span class="eyebrow">And also</span>
      <h2>Every command</h2>
    </div>
    <div class="connectors">
      <?php foreach ([
          ['/docs/usage/', 'server', 'conn add', 'A wizard, or one line with every option'],
          ['/docs/commands/', 'layers', 'conn list', 'Every server, with its notes'],
          ['/docs/usage/', 'terminal', 'conn to', 'The session, in the right folder'],
          ['/docs/commands/', 'eye', 'conn info', 'The details — never the password'],
          ['/docs/commands/', 'edit', 'conn edit', 'Change a server, keep its alias'],
          ['/docs/usage/', 'key', 'conn key', 'Create, show and copy your keys'],
          ['/docs/self-update/', 'refresh', 'conn update', 'The latest version, checked first'],
          ['/docs/production/', 'rocket', 'Then deploy', 'Laravel on your servers with Cipi'],
      ] as [$href, $i, $n, $t]): ?>
        <a class="connector reveal" href="<?= $href ?>"><?= icon($i) ?><span><b><?= e($n) ?></b><span><?= e($t) ?></span></span></a>
      <?php endforeach ?>
    </div>
  </div>
</section>

<?= mk_trust(['Security · ownership', 'Your servers,<br>your keys, your machine.', 'conn is one Bash file on your laptop. No account, no cloud vault, no sync to someone else’s servers: your connections stay in a file you can read.'], [
    ['server', 'Nothing leaves your laptop', 'The connections live in ~/.ssh_connections.conf, one line each, seven fields.', ['No account, no cloud', 'Zero dependencies', 'Open source, MIT licence']],
    ['lock', 'Keys first', 'SSH keys are the default; passwords are the exception, kept where your OS keeps secrets.', ['conn key create, public, reset', 'Passwords in the Keychain, libsecret or pass', 'Never a password in the file']],
    ['shield', 'Safe to update', 'A self-update that checks what it downloads before it replaces anything.', ['Checked with bash -n before installing', 'The previous copy kept as a backup', 'Restored automatically if a check fails']],
]) ?>

<?= mk_audiences(['Built for', 'One command,<br>every server you touch', 'From a single VPS to a fleet behind a bastion.'], [
    ['code', 'Developers', 'Stop copying hosts and ports from notes: conn to production.', ['Aliases with folders', 'Straight into the right directory', 'Completion in bash and zsh']],
    ['building', 'Agencies & freelancers', 'Every client’s servers under a name you remember.', ['Identity file per connection', 'ProxyJump for bastions', 'A table of everything with conn list']],
    ['cloud', 'Hosting & ops teams', 'The same simple tool on every laptop and every jump host.', ['One file in /usr/local/bin', 'macOS and Linux', 'Host keys reset in one command']],
    ['server', 'Sysadmins', 'A Bash script you can read before you trust it.', ['No hidden services', 'Self-update with checks and rollback', 'Passwords only in the OS secret store']],
]) ?>

<section class="section section-alt" id="quickstart">
  <div class="wrap">
    <div class="section-head reveal">
      <span class="eyebrow">Quickstart</span>
      <h2>Three steps, thirty seconds</h2>
      <p>Install it, add a server, connect — then let Tab complete the aliases.</p>
    </div>
    <?= install_player() ?>
    <p style="text-align:center;margin-top:44px"><a class="btn btn-primary" href="/docs/installation/">Read the full guide <?= icon('arrow') ?></a></p>
  </div>
</section>

<section class="section" id="questions">
  <div class="wrap">
    <div class="section-head reveal"><span class="eyebrow">Questions</span><h2>Asked before installing</h2></div>
    <div class="faq">
      <?php foreach ($faq as [$q, $a]): ?><details><summary><?= e($q) ?></summary><p><?= $a ?></p></details><?php endforeach ?>
    </div>
  </div>
</section>

<section class="cta-band">
  <svg class="sketch-ring" viewBox="0 0 100 100" aria-hidden="true"><path d="M50 4C76 3 97 22 96 50S74 97 48 96 3 76 4 49 26 5 52 6" fill="none" stroke="currentColor" stroke-width=".9" stroke-linecap="round"/></svg>
  <?= logo() ?>
  <h2>SSH connections, one command.</h2>
  <p>Open source, MIT. One Bash file, your servers, your keychain.</p>
  <div style="margin-top:32px"><?= install(INSTALL, 'install-cta') ?></div>
  <div class="hero-cta"><a class="btn btn-primary" href="/docs/installation/">Get started <?= icon('arrow') ?></a><a class="btn btn-ghost" href="<?= REPO ?>"><?= icon('github') ?> Star on GitHub</a></div>
</section>
<?php },
];
