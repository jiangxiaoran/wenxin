from __future__ import print_function
import select, socket, threading
def pipe(a,b):
    try:
        while True:
            r,_,_=select.select([a,b],[],[],60)
            if not r: continue
            for src in r:
                dst=b if src is a else a
                data=src.recv(65536)
                if not data: return
                dst.sendall(data)
    except Exception: pass
    finally:
        for s in (a,b):
            try: s.close()
            except Exception: pass
def handle(cli):
    up=socket.socket()
    try: up.connect(('127.0.0.1',3306))
    except Exception as e:
        print('up fail',e); cli.close(); return
    threading.Thread(target=pipe,args=(cli,up),daemon=True).start()
    pipe(up,cli)
srv=socket.socket(); srv.setsockopt(socket.SOL_SOCKET,socket.SO_REUSEADDR,1)
srv.bind(('127.0.0.1',3307)); srv.listen(50)
print('PROXY READY 127.0.0.1:3307 -> 3306', flush=True)
while True:
    c,_=srv.accept(); threading.Thread(target=handle,args=(c,),daemon=True).start()
