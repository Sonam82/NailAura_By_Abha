"""HTTP checks for the native WooCommerce design and public wishlist output."""
from urllib.request import urlopen
from pathlib import Path
from html.parser import HTMLParser
import json,re

BASE='http://nailaura.local'
checks=[]
def get(path):
    with urlopen(BASE+path,timeout=60) as response:
        assert response.status==200, path
        return response.read().decode('utf-8')
def check(ok,message):
    assert ok,message
    checks.append(message); print('PASS:',message,flush=True)

class Cards(HTMLParser):
    def __init__(self): super().__init__(); self.cards=[]; self.links=[]; self.images=[]
    def handle_starttag(self,tag,attrs):
        a=dict(attrs)
        if tag=='button' and 'data-save' in a:self.cards.append(int(a['data-save']))
        if tag=='a':self.links.append(a.get('href',''))
        if tag=='img':self.images.append(a.get('src',''))

shop=get('/shop/')
check('A little something <em>for you.</em>' in shop,'Collection uses the original frontend heading')
check('shop-toolbar' in shop and 'filter-list' in shop and 'product-bottom' in shop,'Collection uses frontend toolbar, filter chips and product cards')
check('nailaura-commerce-js' in shop and 'data-wishlist-count' in shop,'Shared header loads working wishlist controls')
cards=Cards(); cards.feed(shop)
check(len(cards.cards)==8 and len(set(cards.cards))==8,'All eight collection cards have distinct save controls')
for route,phrase in [('/cart/','A bag full of <em>little joys.</em>'),('/my-account/','Welcome <em>back.</em>'),('/my-account/lost-password/','woocommerce-ResetPassword'),('/wishlist/','Your little <em>love list.</em>')]:
    html=get(route); check(phrase in html,'Branded page and native content: '+route)
wish=get('/wishlist/')
check('id="wishlist-content" class="woocommerce"' in wish and 'Your love list is waiting.' in wish,'Wishlist includes styled results container and empty state')
check('Saved on this browser' in wish,'Wishlist explains persistence scope')
check('href="http://nailaura.local/wishlist/"' in shop,'Header and footer link to the published wishlist')
result=json.loads(get('/?rest_route=/nailaura/v1/wishlist&ids=16,49,16,2,17,999999'))
check(result['ids']==[16,49],'Wishlist excludes duplicates, pages, variations and nonexistent IDs')
cards=Cards();cards.feed(result['html'])
check(cards.cards==[16,49],'Wishlist renders requested designs in saved order')
check(all(href.startswith(BASE+'/product/') for href in cards.links),'Every wishlist image, title and options link opens its real product')
check(len(cards.images)==2 and all('/uploads/' in src for src in cards.images),'Wishlist uses actual media-library product illustrations')
check('AI-created design illustration' not in result['html'],'Wishlist omits the removed display label')
empty=json.loads(get('/?rest_route=/nailaura/v1/wishlist&ids='))
check(empty['ids']==[],'Empty wishlist endpoint returns no products')
search=get('/?s=Lavender&post_type=product'); cards=Cards();cards.feed(search)
check(cards.cards==[62] or ('id="product-62"' in search and 'product-section' in search),'Native product search returns the matching card or WooCommerce single-result product redirect')
category=get('/product-category/french-tips/'); cards=Cards();cards.feed(category)
check(cards.cards==[16],'Collection filter links use native product taxonomy')
detail=get('/product/blush-french-elegance/')
check('class="icon-button product-save"' in detail and 'name="attribute_size"' in detail and 'fit-link text-link' in detail,'Product keeps native variation selects, size guide and save action')
check('assets/js/app.js' not in detail and 'assets/js/store.js' not in detail,'Static simulated checkout and cart scripts remain excluded')
Path('wordpress/backups/design-checks.json').write_text(json.dumps({'passed':len(checks),'checks':checks},indent=2))
print(f'PASS: {len(checks)} design and wishlist HTTP checks; browser visual verification is separate.')
