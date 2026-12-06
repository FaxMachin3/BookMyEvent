import http.cookiejar
import os
from pathlib import Path
import re
import socket
import subprocess
import sys
import tempfile
import time
import urllib.request
import urllib.parse
import urllib.error

root=Path(__file__).resolve().parents[1]
php=sys.argv[1] if len(sys.argv)>1 else 'php'
with socket.socket() as s:
    s.bind(('127.0.0.1',0));port=s.getsockname()[1]
with tempfile.TemporaryDirectory(prefix='bme-session-') as sessions:
    command=[php,'-d','session.save_path="'+sessions+'"','-S',f'127.0.0.1:{port}','-t',str(root/'code'/'bms')]
    env={k:v for k,v in os.environ.items() if not k.startswith('BME_DB_')}
    process=subprocess.Popen(command,stdout=subprocess.DEVNULL,stderr=subprocess.DEVNULL,env=env,creationflags=subprocess.CREATE_NO_WINDOW if os.name=='nt' else 0)
    try:
        base=f'http://127.0.0.1:{port}/'
        opener=urllib.request.build_opener(urllib.request.HTTPCookieProcessor(http.cookiejar.CookieJar()))
        for _ in range(40):
            try: response=opener.open(base+'login.php',timeout=2);break
            except urllib.error.URLError:time.sleep(.1)
        else:raise RuntimeError('PHP server did not start')
        cookie=response.headers.get('Set-Cookie','')
        assert 'HttpOnly' in cookie and 'SameSite=Lax' in cookie,cookie
        html=response.read().decode();token=re.search(r'name="csrf_token" value="([^"]+)"',html)[1]
        def post(page,data):
            request=urllib.request.Request(base+page,data=urllib.parse.urlencode(data).encode())
            try:return opener.open(request,timeout=5)
            except urllib.error.HTTPError as error:return error
        response=post('signup.php',{'sname':'anything'})
        assert response.code==403,(response.code,response.read().decode()[:500])
        assert post('signup.php',{'csrf_token':'wrong'}).code==403
        attack='\"><img src=x onerror=alert(1)>'
        response=post('signup.php',{'csrf_token':token,'sname':attack,'semail':'invalid','smob':'bad','suser':'x','spass':'short'})
        html=response.read().decode()
        assert response.code==200
        assert attack not in html and '&lt;img' in html
        assert 'value="short"' not in html
        # No database is configured: a correctly tokened request fails safely, without stack traces.
        response=post('login.php',{'csrf_token':token,'luser':"' OR 1=1 --",'lpass':'invalid'})
        assert response.code==503
        assert 'temporarily unavailable' in response.read().decode()
        try:opener.open(base+'signout.php',timeout=5)
        except urllib.error.HTTPError as error:assert error.code==405
        else:raise AssertionError('GET logout must be rejected')
        response=opener.open(base+'myprofile.php',timeout=5)
        assert response.url.endswith('/login.php')
        assert post('signout.php',{'csrf_token':token}).url.endswith('/login.php')
        print('HTTP checks passed: cookies, CSRF, escaping, safe failure, protected redirects, POST-only logout')
    finally:
        process.terminate();process.wait(timeout=5)
