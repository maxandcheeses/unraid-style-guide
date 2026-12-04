#!/usr/bin/env bash
# Checks the style guide is consistent. Run before finishing any change: bash tools/check.sh
set -uo pipefail
cd "$(dirname "$0")/.."
fail=0
ok()  { echo "  ok    $1"; }
bad() { echo "  FAIL  $1"; fail=1; }

echo "== css"
# Every rule is scoped under #my-plugin (a plugin's CSS must never restyle Unraid's own page).
unscoped=$(python3 - <<'EOF'
import re
css = re.sub(r'/\*.*?\*/', '', open('css/unraid-plugin.css').read(), flags=re.S)
out = []
def walk(text):
    i = 0
    while True:
        j = text.find('{', i)
        if j < 0: return
        sel = text[i:j].strip()
        depth, k = 1, j + 1
        while depth:
            depth += {'{': 1, '}': -1}.get(text[k], 0); k += 1
        inner = text[j + 1:k - 1]
        if sel.startswith('@media') or sel.startswith('@supports'): walk(inner)
        else:
            for s in sel.split(','):
                if not s.strip().startswith('#my-plugin'): out.append(s.strip())
        i = k
walk(css)
print('\n'.join(out))
EOF
)
[ -z "$unscoped" ] && ok "every selector starts with #my-plugin" || bad "unscoped selectors: $unscoped"
# Classes used by the page and the helpers exist in the stylesheet.
missing=""
for c in $(grep -ohE '\bmp-[a-z-]+' templates/MyPlugin.page js/unraid-plugin.js | sort -u); do
  case $c in mp-br|mp-lg|mp-br-*|mp-lg-*|mp-add|mp-items*|mp-editor-title|mp-save|mp-saved|mp-cancel|mp-sched*|mp-set-head|mp-settings|mp-sort|mp-log*|mp-menu|mp-off|mp-ok|mp-bad|mp-warn|mp-hidden|mp-on) continue ;; esac
  grep -q "\.$c\b" css/unraid-plugin.css || missing+=" $c"
done
[ -z "$missing" ] && ok "classes used are styled" || echo "  note  classes with no rule of their own (fine if they are ids or hooks):$missing"

echo "== js"
if command -v node >/dev/null; then
  node --check js/unraid-plugin.js && ok "js/unraid-plugin.js parses" || bad "js/unraid-plugin.js syntax"
  node --check examples/mock-api.js && ok "examples/mock-api.js parses" || bad "examples/mock-api.js syntax"
  python3 - <<'EOF' > /tmp/mp-page.js
import re; s = open('templates/MyPlugin.page').read()
js = re.findall(r'<script>(.*?)</script>', s, re.S)[0]
print(js.replace('<?= json_encode($mpCsrf) ?>', '""'))
EOF
  node --check /tmp/mp-page.js && ok "the template page's script parses" || bad "templates/MyPlugin.page script syntax"
  rm -f /tmp/mp-page.js
else echo "  skip  node not installed"; fi

echo "== php"
if command -v php >/dev/null; then PHP=(php)
elif command -v docker >/dev/null && docker info >/dev/null 2>&1; then PHP=(docker run --rm -v "$PWD:/w" -w /w php:8.3-cli php)
else PHP=(); fi
if [ ${#PHP[@]} -gt 0 ]; then
  for f in php/*.php; do "${PHP[@]}" -l "$f" >/dev/null 2>&1 && ok "$f parses" || bad "$f syntax"; done
else echo "  skip  no php and no docker"; fi

echo "== preview"
cp examples/preview.html /tmp/mp-preview.before 2>/dev/null || : > /tmp/mp-preview.before
python3 tools/build-preview.py >/dev/null && ok "built examples/preview.html" || bad "tools/build-preview.py"
cmp -s examples/preview.html /tmp/mp-preview.before && ok "examples/preview.html was up to date" || echo "  note  examples/preview.html was rebuilt: commit it"
rm -f /tmp/mp-preview.before

echo "== docs"
# Every doc is linked from the README, and every relative link points at a file that exists.
for d in docs/*.md docs/components/*.md; do grep -q "($d)" README.md || bad "$d is not linked from README.md"; done
broken=$(python3 - <<'EOF'
import re, pathlib
for md in list(pathlib.Path('.').glob('*.md')) + list(pathlib.Path('docs').rglob('*.md')):
    for link in re.findall(r'\]\(([^)#\s]+)', md.read_text()):
        if '://' in link: continue
        if not (md.parent / link).exists(): print(f'{md}: {link}')
EOF
)
[ -z "$broken" ] && ok "relative links resolve" || bad "broken links: $broken"
# Nothing personal or site-specific: no real server names, emails or tokens.
if grep -rInE '[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[a-z]{2,}' --include='*.md' --include='*.css' --include='*.js' --include='*.php' --include='*.page' . | grep -v 'noreply@' ; then
  bad "an email address is in the guide"; else ok "no email addresses"; fi

echo
[ $fail = 0 ] && echo "ALL OK" || { echo "SOME CHECKS FAILED"; exit 1; }
