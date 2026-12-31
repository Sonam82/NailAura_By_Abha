from pathlib import Path
import re, shutil, zipfile
root=Path(__file__).resolve().parents[1]
plugin=root/'wordpress/nailaura-design'
out=plugin/'templates/content'
out.mkdir(exist_ok=True)
for name in ['about','nail-care','size-guide']:
    source=(root/(name+'.html')).read_text(encoding='utf-8')
    content=re.search(r'<main id="main">(.*?)</main>',source,re.S).group(1)
    (out/(name+'.html')).write_text(content,encoding='utf-8')
shutil.copy2(root/'assets/images/nail-collection.webp',plugin/'assets/images/nail-collection.webp')
with zipfile.ZipFile(root/'wordpress/nailaura-design.zip','w',zipfile.ZIP_DEFLATED) as archive:
    for path in plugin.rglob('*'):
        if path.is_file():archive.write(path,path.relative_to(plugin.parent))
print('Built wordpress/nailaura-design.zip')
