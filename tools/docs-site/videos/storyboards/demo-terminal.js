/* Product demo: install, add, list, connect, keys */
bootDemo({
  "kicker": "Demo · Terminal",
  "title": "Every server, one alias away",
  "sub": "Install it, save a server, connect, manage keys.",
  "cta": "conn.web.ap.it/docs/installation",
  "points": ["Every server under a short alias", "Keys first, passwords in the OS secret store", "One Bash file you can read"],
  "chapters": [
    { "term": "install", "label": "Install it in one line", "short": "Install", "sub": "One line, one file", "notes": [[1.0, "One Bash file in /usr/local/bin, checked before it is installed."]] },
    { "term": "session", "label": "Add, list, connect", "short": "Connect", "sub": "Save once, then conn to", "speed": 1.1, "notes": [[6.5, "The password stays in the OS secret store, never in the file."]] },
    { "term": "keys", "label": "Keys, host keys, updates", "short": "Keys", "sub": "Keys, host keys, updates" }
  ]
});
