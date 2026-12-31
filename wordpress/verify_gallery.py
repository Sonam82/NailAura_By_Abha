"""Check the classic gallery/review assets required by the branded product page."""
from urllib.request import urlopen
from html.parser import HTMLParser
import json

class Product(HTMLParser):
    def __init__(self):super().__init__();self.scripts={};self.image=None;self.lightbox=False;self.style=None;self.captions=[]
    def handle_starttag(self,tag,attrs):
        a=dict(attrs)
        if tag=='script' and a.get('id'):self.scripts[a['id']]=a.get('src','')
        if tag=='img' and 'wp-post-image' in a.get('class','') and not self.image:self.image=a.get('src')
        if 'pswp' in a.get('class','').split():self.lightbox=True
        if tag=='link' and a.get('id')=='nailaura-woocommerce-css':self.style=a.get('href')
        if 'data-caption' in a:self.captions.append(a['data-caption'])
        if a.get('data-product_variations') and a['data-product_variations']!='false':
            self.captions.extend(item.get('image',{}).get('caption','') for item in json.loads(a['data-product_variations']))

for slug in ['blush-french-elegance','lavender-bloom']:
    with urlopen('http://nailaura.local/product/'+slug+'/',timeout=60) as r:html=r.read().decode()
    page=Product();page.feed(html)
    for handle in ['wc-single-product-js','wc-flexslider-js','wc-zoom-js','wc-photoswipe-ui-default-js']:
        assert handle in page.scripts, f'{slug}: missing required gallery/review script {handle}'
    assert 'wc_single_product_params' in html,'Gallery settings are missing'
    assert page.lightbox,'Lightbox container is missing'
    with urlopen(page.style,timeout=60) as r:css=r.read().decode()
    assert '.woocommerce-product-gallery{opacity:1!important}' in css,'Gallery must remain visible before JS initialization'
    for url in page.scripts.values():
        if any(name in url for name in ['single-product.min.js','jquery.flexslider.min.js','photoswipe-ui-default.min.js','jquery.zoom.min.js']):
            with urlopen(url,timeout=60) as r:assert r.status==200,'Gallery dependency cannot load'
    assert page.image,'Product image is missing'
    with urlopen(page.image,timeout=60) as r:
        assert r.status==200 and r.headers['Content-Type'].startswith('image/'),'Product image does not load'
    assert 'name="rating"' in html and 'name="comment"' in html,'Native review form missing'
    assert all('AI-created design illustration' not in caption for caption in page.captions),'Removed label must not return in lightbox captions'
    print('PASS: image responds, gallery/review scripts and native review form present:',slug,flush=True)
