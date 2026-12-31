"""Regression: branded WooCommerce CSS must match actual rendered descendants.

The body carries both classes. `.nailaura-wp .woocommerce` still needs a
separate inner WooCommerce element; content-only HTTP checks missed this.
"""
from html.parser import HTMLParser
from urllib.request import urlopen

class StyleScope(HTMLParser):
    voids={'area','base','br','col','embed','hr','img','input','link','meta','param','source','track','wbr'}
    def __init__(self):
        super().__init__(); self.stack=[]; self.targets=[]
    def handle_starttag(self, tag, attributes):
        attrs=dict(attributes); classes=set(attrs.get('class','').split())
        if 'product-picture' in classes or 'summary' in classes:
            branded=False; scoped=False
            for _,ancestor in self.stack:
                if branded and 'woocommerce' in ancestor: scoped=True
                if 'nailaura-wp' in ancestor: branded=True
            self.targets.append((classes,scoped))
        if tag not in self.voids:self.stack.append((tag,classes))
    def handle_endtag(self, tag):
        for i in range(len(self.stack)-1,-1,-1):
            if self.stack[i][0]==tag:
                self.stack=self.stack[:i];break

paths=['/shop/','/product-category/french-tips/','/product/blush-french-elegance/','/product/lavender-bloom/']
failures=[]
for path in paths:
    with urlopen('http://nailaura.local'+path,timeout=60) as response:
        parser=StyleScope(); parser.feed(response.read().decode('utf-8'))
    assert parser.targets, f'No commerce content found: {path}'
    unstyled=[classes for classes,scoped in parser.targets if not scoped]
    if unstyled: failures.append(path); print('FAIL: branded CSS cannot match',path,flush=True)
    else:print('PASS: branded CSS matches every card / product summary:',path,flush=True)
assert not failures, 'Missing inner WooCommerce style scope: '+', '.join(failures)
