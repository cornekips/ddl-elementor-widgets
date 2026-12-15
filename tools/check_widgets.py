#!/usr/bin/env python3
"""Static checks and manifest for the DDL widget plugin. No WordPress needed.

  python3 tools/check_widgets.py                       check the widgets against the brand rules
  python3 tools/check_widgets.py --write-allowlist     record today's exceptions (review the diff first)
  python3 tools/check_widgets.py --manifest out.json   write a manifest of every widget and control

Rules (each violation is keyed widget:control:rule and can be allowlisted in tools/check-allowlist.txt):
  colour-off-brand   a colour control defaults to something outside the brand palette
  text-default       a text or textarea control defaults to placeholder text instead of empty
  items-default      a repeater defaults to placeholder items instead of empty
  hash-link          a control defaults to a '#' link
  banned-string      a fabricated or unverifiable statistic appears anywhere in a widget file

The allowlist is a ratchet: existing exceptions pass, any new one fails. Remove lines as widgets are cleaned up.
Exit code 1 if there is a violation that is not allowlisted.
"""
import argparse
import json
import re
import sys
from pathlib import Path

REPO = Path(__file__).resolve().parent.parent
WIDGETS = REPO / 'ddl-elementor-widgets' / 'widgets'
ALLOWLIST = Path(__file__).resolve().parent / 'check-allowlist.txt'

BRAND = {'#1C768C', '#042F46', '#333333', '#FCB615', '#269EBB', '#F58520', '#8DCBE8', '#FFF8E8', '#F7FBFD', '#EAF6FB', '#CFE8F5', '#FEF1D2', '#F1F1F1', '#FFFFFF'}
BANNED = ['98%', 'Client Satisfaction', '1,200+', '15+', 'Years of Experience', 'Satisfaction Rate',
          # GHCA leftovers that must never appear on the DDL site
          'NDIS Registered', '1300 157 715', '1300157715', 'Glow Health', 'ghca.com.au',
          # DDL is not DGR endorsed: gifts are not tax deductible, so never claim they are
          'are tax deductible', 'tax deductible donation', 'tax-deductible donation']
CHROME = {'footer', 'mega-menu', 'mobile-menu', 'mobile-topbar', 'arc-grid'}


def skip_string(s, i):
    q = s[i]; i += 1
    while i < len(s):
        if s[i] == '\\': i += 2; continue
        if s[i] == q: return i + 1
        i += 1
    raise ValueError('unterminated string')


def balanced(s, i):
    pairs = {'(': ')', '[': ']', '{': '}'}
    stack = [pairs[s[i]]]; i += 1
    while i < len(s) and stack:
        c = s[i]
        if c in '\'"': i = skip_string(s, i); continue
        if c in pairs: stack.append(pairs[c])
        elif c == stack[-1]: stack.pop()
        i += 1
    return i


def controls(src):
    for m in re.finditer(r"add_control\(\s*(['\"])(\w+)\1\s*,", src):
        a = src.index('(', m.start()); b = balanced(src, a)
        yield m.group(2), src[a:b]


def top_default(seg):
    for m in re.finditer(r"(['\"])default\1\s*=>\s*", seg):
        depth = 0; i = 0
        while i < m.start():
            c = seg[i]
            if c in '\'"': i = skip_string(seg, i); continue
            if c in '([{': depth += 1
            elif c in ')]}': depth -= 1
            i += 1
        if depth != 2: continue
        v = m.end()
        if seg[v] in '\'"': return seg[v + 1:skip_string(seg, v) - 1], 'str'
        if seg[v] == '[': return seg[v:balanced(seg, v)], 'arr'
        end = v
        while seg[end] not in ',]\n': end += 1
        return seg[v:end].strip(), 'raw'
    return None, None


def ctype(seg):
    m = re.search(r"(?:\$CM|Controls_Manager)::(\w+)", seg)
    return m.group(1) if m else ''


def scan():
    out = []
    for f in sorted(WIDGETS.glob('ddl-*.php')):
        name = f.stem
        src = f.read_text()
        title = re.search(r"get_title\(\)\s*\{\s*return\s+__\(\s*'([^']+)'", src)
        wname = re.search(r"get_name\(\)\s*\{\s*return\s+'([^']+)'", src)
        rows = []
        for cid, seg in controls(src):
            t = ctype(seg)
            d, kind = top_default(seg)
            rows.append({'id': cid, 'type': t, 'default': d, 'default_kind': kind})
        out.append({'file': name, 'src': src, 'name': wname.group(1) if wname else name,
                    'title': title.group(1) if title else name, 'controls': rows,
                    'chrome': name[len('ddl-'):] in CHROME})
    return out


def violations(widgets):
    v = set()
    for w in widgets:
        for c in w['controls']:
            key = f"{w['name']}:{c['id']}"
            d, k, t = c['default'], c['default_kind'], c['type']
            if d in (None, ''): continue
            if t == 'COLOR' and k == 'str':
                if d.upper() not in BRAND: v.add(f'{key}:colour-off-brand')
            elif t in ('TEXT', 'TEXTAREA', 'WYSIWYG') and k == 'str':
                v.add(f'{key}:text-default')
            elif t == 'REPEATER' and k == 'arr' and re.sub(r'\s', '', d) != '[]':
                v.add(f'{key}:items-default')
            if k == 'str' and d.strip() == '#': v.add(f'{key}:hash-link')
            if k == 'arr' and re.search(r"'url'\s*=>\s*'#'", d): v.add(f'{key}:hash-link')
        for s in BANNED:
            if s in w['src']: v.add(f"{w['name']}:*:banned-string:{s}")
    return v


def main():
    ap = argparse.ArgumentParser()
    ap.add_argument('--write-allowlist', action='store_true')
    ap.add_argument('--manifest')
    a = ap.parse_args()
    widgets = scan()
    if a.manifest:
        man = {'widgets': [{'name': w['name'], 'title': w['title'], 'chrome': w['chrome'],
                            'controls': [{k: c[k] for k in ('id', 'type', 'default')} for c in w['controls']
                                         if c['type'] and not c['id'].startswith('_')]} for w in widgets],
               'brand_palette': sorted(BRAND)}
        Path(a.manifest).write_text(json.dumps(man, indent=1) + '\n')
        print(f"manifest: {len(man['widgets'])} widgets written to {a.manifest}")
    found = violations(widgets)
    if a.write_allowlist:
        ALLOWLIST.write_text('# Existing exceptions. Remove a line when the widget is cleaned up. New violations fail CI.\n'
                             + '\n'.join(sorted(found)) + '\n')
        print(f'allowlist written: {len(found)} entries')
        return 0
    allowed = {l.strip() for l in ALLOWLIST.read_text().splitlines() if l.strip() and not l.startswith('#')} if ALLOWLIST.exists() else set()
    new = sorted(found - allowed); stale = sorted(allowed - found)
    print(f'{len(widgets)} widgets, {len(found)} violations, {len(allowed)} allowlisted')
    for s in stale: print(f'  note: allowlist entry no longer needed: {s}')
    for s in new: print(f'  ERROR new violation: {s}')
    if new:
        print('Fix the widget (blank the default, use a brand colour) or, if truly needed, add the line to tools/check-allowlist.txt.')
        return 1
    return 0


sys.exit(main())
