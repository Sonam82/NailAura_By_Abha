"""HTTP/Store API integration checks. Never submits an order or payment."""
from pathlib import Path
from urllib.request import Request, build_opener, HTTPCookieProcessor
from urllib.error import HTTPError
from urllib.parse import urlencode
from http.cookiejar import CookieJar
from concurrent.futures import ThreadPoolExecutor
import json,re

ROOT=Path(__file__).resolve().parent
BASE='http://nailaura.local'
catalog=json.loads((ROOT/'backups/published-catalog.json').read_text(encoding='utf-8-sig'))
results=[]
def check(condition,message):
    if not condition:raise AssertionError(message)
    results.append(message);print('PASS:',message,flush=True)

def page(path):
    opener=build_opener()
    try:
        with opener.open(BASE+path,timeout=60) as response:
            return path,response.status,response.read().decode('utf-8'),response.geturl()
    except HTTPError as response:return path,response.code,response.read().decode('utf-8'),response.geturl()

paths=['/','/?page_id=7','/?page_id=8','/?page_id=10','/?page_id=12','/?page_id=13','/?page_id=14','/?page_id=15','/?page_id=2','/?s=Lavender&post_type=product','/missing-nailaura-verification-page/']
paths += [p['url'].replace(BASE,'') for p in catalog]
with ThreadPoolExecutor(max_workers=2) as pool:
    for path,status,html,url in pool.map(page,paths):
        expected=404 if 'missing-nailaura' in path else 200
        check(status==expected,f'HTTP {expected}: {path}')
        check('nailaura-wp' in html and 'nailaura-brand-css' in html,f'Brand wrapper and styles: {path}')
        check('Fatal error' not in html and 'NailAuraApp' not in html,f'Native rendering: {path}')
        if '/product/' in path:
            check('variations_form' in html and 'wp-post-image' in html,f'Native variation form and product image: {path}')

opener=build_opener(HTTPCookieProcessor(CookieJar()))
token=None
def api(endpoint,body=None):
    global token
    headers={'Accept':'application/json'}
    if token:headers['Cart-Token']=token
    data=None
    if body is not None:data=json.dumps(body).encode();headers['Content-Type']='application/json'
    req=Request(BASE+'/?rest_route=/wc/store/v1/'+endpoint,data=data,headers=headers)
    with opener.open(req,timeout=60) as response:
        token=response.headers.get('Cart-Token',token)
        return json.loads(response.read())

products=api('products&per_page=100')
check(len(products)==8,'Store API exposes exactly eight published designs')
check(all(p['images'] for p in products),'Every published design has a media-library image')
cart=api('cart')
check(cart['items_count']==0,'Isolated test cart starts empty')
first=catalog[0]
try:
    cart=api('cart/add-item',{'id':first['variation'],'quantity':1})
    check(cart['items_count']==1,'Native Store API adds a selected variation')
    check(cart['totals']['currency_code']=='INR','WooCommerce calculates prices in INR')
    check(cart['items'][0]['variation'],'Selected options are retained in the cart')
    key=cart['items'][0]['key']
    amount=round(float(first['price'])*100)
    check(int(cart['totals']['total_items'])==amount,'Cart subtotal matches the supplied product price')
    cart=api('cart/update-item',{'key':key,'quantity':2})
    check(cart['items_count']==2 and int(cart['totals']['total_items'])==amount*2,'Quantity changes recalculate native totals')
    try:
        api('cart/apply-coupon',{'code':'nailaura-invalid-verification-code'})
        raise AssertionError('Invalid coupon unexpectedly accepted')
    except HTTPError as error:check(error.code==400,'Invalid coupon produces a native validation error')
finally:
    current=api('cart')
    for item in current['items']:api('cart/remove-item',{'key':item['key']})
check(api('cart')['items_count']==0,'API test cart cleaned up')

# Exercise the classic product form too, with a separate native cookie session.
classic=build_opener(HTTPCookieProcessor(CookieJar()))
payload={'add-to-cart':first['id'],'product_id':first['id'],'variation_id':first['variation'],'quantity':1,**first['attributes']}
classic.open(Request(first['url'],data=urlencode(payload).encode()),timeout=60).read()
with classic.open(BASE+'/?page_id=8',timeout=60) as response:
    html=response.read().decode('utf-8')
    check('nailaura-wp' in html and ('wp-block-woocommerce-cart' in html or 'woocommerce-cart-form' in html),'Native cart page renders in branded layout')
with classic.open(BASE+'/?page_id=9',timeout=60) as response:
    html=response.read().decode('utf-8')
    check('nailaura-wp' in html and ('wp-block-woocommerce-checkout' in html or 'woocommerce-checkout' in html),'Native checkout renders without submitting an order')
# Clean the classic cookie session through its Store API token.
opener=classic;token=None
current=api('cart')
check(current['items_count']==1,'Classic form saved the selected variation in a WooCommerce session')
for item in current['items']:api('cart/remove-item',{'key':item['key']})
check(api('cart')['items_count']==0,'Classic test cart cleaned up')

(ROOT/'backups/live-checks.json').write_text(json.dumps({'passed':len(results),'checks':results},indent=2))
print('PASS:',len(results),'live checks; no order or payment was submitted.',flush=True)
