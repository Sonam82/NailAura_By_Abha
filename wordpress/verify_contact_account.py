from urllib.request import urlopen
from html.parser import HTMLParser
class Page(HTMLParser):
    def __init__(self):super().__init__();self.links=[];self.styles=[]
    def handle_starttag(self,t,attrs):
        a=dict(attrs)
        if t=='a':self.links.append(a.get('href',''))
        if t=='link' and a.get('rel')=='stylesheet':self.styles.append(a.get('href',''))

for route in ['/', '/contact/', '/my-account/', '/my-account/lost-password/', '/my-account/orders/', '/my-account/edit-address/', '/my-account/edit-account/', '/my-account/payment-methods/']:
    with urlopen('http://nailaura.local'+route,timeout=60) as r:html=r.read().decode()
    page=Page();page.feed(html)
    assert 'mailto:sharmaabha0913@gmail.com' in page.links and 'tel:+918423040913' in page.links,route
    assert any('/assets/css/account.css' in u for u in page.styles),route
    assert 'Fatal error' not in html,route
    if route=='/contact/':assert 'studio-contact' in html and 'mailto:' in html
    if route.startswith('/my-account/') and 'lost-password' not in route:assert 'woocommerce-form-login' in html,'Guest account routes must preserve native authentication'
    if 'lost-password' in route:assert 'lost_reset_password' in html and 'woocommerce-lost-password-nonce' in html
    print('PASS: contact links, shared styles and native access flow:',route,flush=True)
