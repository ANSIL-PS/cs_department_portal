import os
import re
from urllib.parse import urlparse

root = r"c:\xampp\htdocs\cs-department-website"
report = []
missing = []

attr_re = re.compile(r'(?:href|src)\s*=\s*"([^"]+)"', re.IGNORECASE)

for dirpath, dirnames, filenames in os.walk(root):
    for fname in filenames:
        if not fname.lower().endswith(('.php', '.html', '.htm')):
            continue
        fpath = os.path.join(dirpath, fname)
        rel_from = os.path.relpath(dirpath, root)
        with open(fpath, 'r', encoding='utf-8', errors='ignore') as f:
            content = f.read()
        for m in attr_re.finditer(content):
            target = m.group(1).strip()
            if not target:
                continue
            # Skip external links and protocols
            if re.match(r'^(https?:|mailto:|tel:|javascript:|#)', target, re.I):
                continue
            # Skip PHP-embedded or dynamic/template links
            if '<?' in target or '?>' in target or '<?php' in target or '<?=' in target or '<?=' in target:
                continue
            if '$' in target or '{' in target or ' . ' in target:
                continue
            # Strip query and fragment
            target_path = target.split('?',1)[0].split('#',1)[0]
            # If the path is explicitly relative (starts with ../ or ./), resolve from the file dir
            if target_path.startswith('../') or target_path.startswith('./'):
                candidate = os.path.normpath(os.path.join(dirpath, target_path.replace('/', os.sep)))
            else:
                # By default resolve relative to the file directory, except for shared includes
                # files (e.g., files under 'includes/') which typically reference root paths.
                norm_dir = os.path.normpath(dirpath).replace('\\', '/')
                if norm_dir.endswith('/includes') or '/includes/' in norm_dir:
                    candidate = os.path.join(root, target_path.lstrip('/').replace('/', os.sep))
                else:
                    # If the target contains a directory separator (e.g., 'bca/index.php'),
                    # treat it as root-relative. Otherwise resolve relative to file directory.
                    if '/' in target_path:
                        candidate = os.path.join(root, target_path.lstrip('/').replace('/', os.sep))
                    else:
                        candidate = os.path.normpath(os.path.join(dirpath, target_path.replace('/', os.sep)))
            exists = os.path.exists(candidate)
            report.append((os.path.relpath(fpath, root), target, os.path.relpath(candidate, root) if candidate.startswith(root) else candidate, exists))
            if not exists:
                missing.append((os.path.relpath(fpath, root), target, os.path.relpath(candidate, root)))

out_dir = os.path.join(root, 'tools', 'link_check_report')
os.makedirs(out_dir, exist_ok=True)
report_file = os.path.join(out_dir, 'report.txt')
with open(report_file, 'w', encoding='utf-8') as rf:
    rf.write('Found {} references\n\n'.format(len(report)))
    for r in report:
        rf.write('{} -> {} -> {} -> {}\n'.format(r[0], r[1], r[2], 'OK' if r[3] else 'MISSING'))
    rf.write('\nMissing references:\n')
    for m in missing:
        rf.write('{} -> {} -> {}\n'.format(m[0], m[1], m[2]))

print('Scan complete. Total references: {}'.format(len(report)))
print('Missing references: {}'.format(len(missing)))
print('Report saved to: {}'.format(report_file))
