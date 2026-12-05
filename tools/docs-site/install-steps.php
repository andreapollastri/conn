<?php

/**
 * The installation, step by step, for the terminal player of the home page:
 * what you type and what it prints. Steps: ['c' => command] typed, ['o' => line | [[text, class], …]] printed,
 * ['bar' => label, 'ms' => …] a progress bar, ['wait' => ms].
 */

return [
    [
        'label' => 'Install',
        'text' => 'One line: the installer drops <code>conn</code> into <code>/usr/local/bin</code>. Bash 3.2+, OpenSSH and a clipboard tool.',
        'title' => 'conn — install',
        'script' => [
            ['c' => 'curl -fsSL https://conn.web.ap.it/setup.sh | bash'],
            ['o' => [['=== Installing conn (SSH Connection Manager) ===', 'cyan']], 'd' => 300],
            ['o' => [['Downloading conn...', 'warn']], 'd' => 300],
            ['bar' => 'Checking the script (bash -n)', 'ms' => 700],
            ['o' => [['Installing to /usr/local/bin/ ...', 'warn']], 'd' => 300],
            ['o' => [['✓ conn installed successfully!', 'ok']], 'd' => 300],
        ],
    ],
    [
        'label' => 'Add a server',
        'text' => 'With the wizard, or in one line with the folder, the key and the jump host.',
        'title' => 'conn — add',
        'script' => [
            ['c' => 'conn add'],
            ['o' => [['Type alias: ', 'warn'], 'production'], 'd' => 300],
            ['o' => [['Type user (default: root): ', 'warn'], 'deploy'], 'd' => 200],
            ['o' => [['Type host: ', 'warn'], 'prod.example.com'], 'd' => 200],
            ['o' => [['Type remote folder (optional): ', 'warn'], '/var/www/myapp'], 'd' => 200],
            ['o' => [['ProxyJump host (optional): ', 'warn'], 'bastion'], 'd' => 200],
            ['o' => [['✓ Connection \'production\' added successfully!', 'ok']], 'd' => 300],
        ],
    ],
    [
        'label' => 'Connect',
        'text' => 'By name, through the bastion, straight into the folder.',
        'title' => 'conn — connect',
        'script' => [
            ['c' => 'conn to production'],
            ['o' => [['Connecting to production...', 'ok']], 'd' => 300],
            ['o' => '  deploy@prod.example.com:22', 'd' => 120],
            ['o' => [['  📂 /var/www/myapp', 'warn']], 'd' => 120],
            ['o' => [['  ↪ bastion', 'warn']], 'd' => 120],
            ['o' => [['deploy@prod:/var/www/myapp$ ', 'lime']], 'd' => 500],
        ],
    ],
    [
        'label' => 'Completion',
        'text' => 'Aliases on Tab, in bash or zsh: one command adds the loader to your shell.',
        'title' => 'conn — completion',
        'script' => [
            ['c' => 'conn completion zsh'],
            ['o' => [['✓ zsh completion installed in ~/.zshrc.', 'ok']], 'd' => 300],
            ['c' => 'conn to pr', 'nocopy' => true],
            ['o' => [['production', 'lime']], 'd' => 400],
        ],
    ],
];
