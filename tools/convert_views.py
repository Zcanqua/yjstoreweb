import os,re
from html import escape
from components import get_header,get_footer,get_bottom_nav,get_floating_points,get_cookie_consent

ROOT=r"F:\VSCODE\BELAJAR_LARAVEL\resources\views"
OUT=r"F:\VSCODE\BELAJAR_LARAVEL\html"
ROUTES={
'home':'home.html','login':'login.html','register':'register.html','password.otp.show':'password-otp.html',
'game':'game.html','limited':'limited.html','privacy':'privacy.html','transaksi':'transaksi.html',
'saldo':'saldo.html','ewallet':'ewallet.html','akun':'akun.html','profile.edit':'akun-profil.html',
'profile.favorite':'akun-favorite.html','profile.password.edit':'akun-password.html','profile.pin.edit':'akun-pin.html',
'points.vouchers':'point-vouchers.html','chat':'chat.html','forum':'forum.html','checkout.store':'checkout.html',
'checkout.preview':'checkout.html','checkout.preview.show':'checkout.html','games.topup':'topup-game.html',
'pesanan.show':'pesanan-detail.html','admin.dashboard':'admin/dashboard.html',
'admin.products.index':'admin/products-index.html','admin.products.create':'admin/products-create.html',
'admin.products.edit':'admin/products-edit.html','admin.products.update':'admin/products-edit.html',
'admin.orders.index':'admin/orders-index.html','admin.orders.create':'admin/orders-create.html',
'admin.orders.edit':'admin/orders-edit.html','admin.orders.update':'admin/orders-edit.html',
'admin.chats.index':'admin/chats-index.html','admin.chats.show':'admin/chats-show.html',
'admin.roles.index':'admin/roles-index.html','admin.appearance.show':'admin/appearance-show.html',
'admin.games.index':'admin/games-index.html','admin.category-icons.index':'admin/category-icons-index.html',
'admin.home-slides.index':'admin/home-slides-index.html'
}
ROUTE_RE=re.compile(r"route\(\s*['\"]([^'\"]+)['\"](?:\s*,[^)]*)?\)")

def expr_value(expr):
    s=expr.strip()
    if s.startswith("asset("):
        m=re.search(r"asset\(['\"]([^'\"]+)",s)
        return m.group(1) if m else "asset/style.css"
    route=re.match(r"route\(\s*['\"]([^'\"]+)",s)
    if route: return ROUTES.get(route.group(1),"#")
    if s.startswith("url('/") or s.startswith('url("/'):
        key=s.split("/")[1].split("'")[0].split('"')[0]
        return ROUTES.get(key,"#")
    if 'auth()->user()->name' in s or 'user()->name' in s: return 'User Demo'
    if 'auth()->user()->email' in s or 'user()->email' in s: return 'user@example.com'
    if 'filemtime(' in s: return ''
    if 'pageAppearance->get' in s: return '#5f6569'
    if 'forumAppearance->get' in s: return '#c7192b'
    if 'profile_photo_url' in s or 'logo_path' in s: return ''
    if 'balance' in s: return '150.000'
    if 'points' in s: return '2.500'
    if 'date(' in s: return '2026'
    if 'number_format' in s: return '150.000'
    if '$stage' in s: return 'Lupa Password'
    if 'csrf_token' in s: return ''
    if 'config(' in s: return 'YJ Store'
    if 'app()->getLocale' in s: return 'id'
    if 'old(' in s: return ''
    if 'request(' in s: return ''
    if 'session(' in s: return ''
    if 'strtoupper' in s and 'name' in s: return 'U'
    if '->name' in s: return 'Mobile Legends'
    if '->description' in s: return 'Top up game dengan cepat dan aman.'
    if '->slug' in s: return 'mobile-legends'
    if '->product_name' in s: return 'Paket Diamond'
    if '->product_detail' in s: return 'Paket pilihan'
    if '->price' in s: return '10.000'
    if '->email' in s: return 'user@example.com'
    if '->phone' in s: return '081234567890'
    if '->order_number' in s: return 'YJ-2026-001'
    if '->game_name' in s: return 'Mobile Legends'
    if '->status' in s: return 'Berhasil'
    if '->body' in s: return 'Halo, saya membutuhkan bantuan.'
    if '->created_at' in s: return '22-11-2026'
    if '->id' in s: return '1'
    if '->' in s or s.startswith('$'): return 'User Demo'
    if s in ('true','false','null'): return ''
    if s.startswith("'") or s.startswith('"'): return s[1:-1]
    return 'Demo'

def remove_directives(src):
    directives = {
        'if','elseif','else','endif','auth','endauth','guest','endguest',
        'foreach','endforeach','forelse','empty','endforelse','for','endfor',
        'switch','endswitch','case','break','default','isset','endisset',
        'unless','endunless','error','enderror','selected','disabled','vite','php',
        'csrf','method','json','include'
    }
    out=[]
    i=0
    while i < len(src):
        if src[i]=='@':
            match=re.match(r'@([A-Za-z_][A-Za-z0-9_]*)',src[i:])
            if match and match.group(1) in directives:
                name=match.group(1)
                i+=len(match.group(0))
                while i<len(src) and src[i].isspace(): i+=1
                if i<len(src) and src[i]=='(':
                    depth=0
                    quote=None
                    escaped=False
                    while i<len(src):
                        ch=src[i]
                        if quote:
                            if escaped: escaped=False
                            elif ch=='\\': escaped=True
                            elif ch==quote: quote=None
                        elif ch in "'\"": quote=ch
                        elif ch=='(': depth+=1
                        elif ch==')':
                            depth-=1
                            if depth==0:
                                i+=1
                                break
                        i+=1
                continue
        out.append(src[i])
        i+=1
    return ''.join(out)

def to_static(src,relpath,depth=None):
    if depth is None:
        depth=relpath.count(os.sep)
    asset_prefix='../'*depth+'asset/'
    # The view directory nesting determines path from output location.
    src=re.sub(r"@include\(['\"]partials\.desktop-store-header['\"]\)", lambda m:get_header(depth=depth),src)
    src=re.sub(r"@include\(['\"]partials\.home-footer['\"]\)", lambda m:get_footer(depth),src)
    src=re.sub(r"@include\(['\"]partials\.floating-points-link['\"]\)", lambda m:get_floating_points(depth),src)
    src=re.sub(r"@include\(['\"]partials\.cookie-consent['\"]\)", lambda m:get_cookie_consent(depth),src)
    # Static paths for the copied assets.
    src=re.sub(r"\{\{\s*asset\(['\"]([^'\"]+)['\"]\)\s*\}\}",lambda m:asset_prefix+m.group(1).replace('asset/','',1),src)
    src=re.sub(r"\{\{\s*Storage::disk\(['\"]public['\"]\)->url\((.*?)\)\s*\}\}",lambda m:asset_prefix+'games/4z3KoFruBmPjw7KexVJaFjLJXMdZSgCKmvBo7A0q.jpg',src)
    def route_href(match):
        target=ROUTES.get(match.group(1),'#')
        if depth and target.startswith('../'):
            target=target[3:]
        elif depth and target.startswith('admin/'):
            target=target[len('admin/'):]
        return ('../' if depth and not target.startswith('../') else '')+target
    src=re.sub(r"\{\{\s*route\(\s*['\"]([^'\"]+)['\"](?:\s*,.*?)?\)\s*\}\}",route_href,src)
    # Remove Blade directives which do not produce static content. Keep one copy of loop bodies.
    src=re.sub(r"@php\b.*?@endphp",'',src,flags=re.S)
    src=remove_directives(src)
    # Convert interpolated Blade expressions to readable sample values.
    src=re.sub(r"\{\{\s*(.*?)\s*\}\}",lambda m:escape(expr_value(m.group(1)),quote=False),src,flags=re.S)
    # Normalize legacy app-root URLs to static page names.
    for route,page in ROUTES.items():
        target=page
        if depth and target.startswith('admin/'): target=target[len('admin/'):]
        src=src.replace('href="/'+route+'"',f'href="{("../" if depth and not target.startswith("../") else "")}{target}"')
    src=src.replace('href="/"',f'href="{("../" if depth else "")}home.html"')
    src=re.sub(r'\s+action="#[^\"]*"',' action="#"',src)
    # Replace Tailwind-only navigation utilities with classes in asset/style.css.
    src=re.sub(r'(<nav\s+class=")bottom-nav[^"]*(")',r'\1bottom-nav\2',src)
    src=re.sub(r'(<a\s+[^>]*class=")nav-item(?:\s+[^"]*)?(")',lambda m:m.group(1)+'nav-item'+(' active' if 'active' in m.group(0) else '')+m.group(2),src)
    # Standalone form examples do not have a server endpoint.
    src=re.sub(r'(<form\b(?=[^>]*\bmethod="POST")[^>]*?)\s+action="[^"]*"',r'\1 action="#"',src)
    src=re.sub(r'\?v=""', '', src)
    return src

for dirpath,_,files in os.walk(ROOT):
    for name in files:
        if not name.endswith('.blade.php'): continue
        rel=os.path.relpath(os.path.join(dirpath,name),ROOT)
        if rel=='home.blade.php': continue
        # Convert all customer-facing and admin pages; preserve route-style names without directories where they are unique.
        if rel.startswith('admin'+os.sep):
            sub=rel[len('admin'+os.sep):].replace(os.sep,'-').replace('.blade.php','.html')
            outrel=os.path.join('admin',sub)
            depth=1
        elif rel.startswith('auth'+os.sep):
            outrel='password-otp.html'
            depth=0
        elif rel.startswith('emails'+os.sep):
            outrel='password-reset-email.html'
            depth=0
        elif rel.startswith('pdf'+os.sep):
            outrel='transaksi-struk.html'
            depth=0
        elif rel.startswith('partials'+os.sep):
            continue
        else:
            outrel=name.replace('.blade.php','.html')
            depth=0
        with open(os.path.join(dirpath,name),encoding='utf-8') as f: content=f.read()
        html=to_static(content,rel,depth)
        outpath=os.path.join(OUT,outrel)
        os.makedirs(os.path.dirname(outpath),exist_ok=True)
        with open(outpath,'w',encoding='utf-8') as f: f.write(html.strip()+'\n')
        print('[OK]',outrel)
