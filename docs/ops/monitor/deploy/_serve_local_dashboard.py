#!/usr/bin/env python
# -*- coding: utf-8 -*-
"""本机冒烟：在 18080 提供看板，并把 /status.json 映射到 data/status.json。"""
from __future__ import print_function
import os
import sys

try:
    from http.server import SimpleHTTPRequestHandler, ThreadingHTTPServer
except ImportError:
    from BaseHTTPServer import BaseHTTPRequestHandler  # noqa
    from SocketServer import ThreadingTCPServer as ThreadingHTTPServer  # noqa
    SimpleHTTPRequestHandler = None

ROOT = os.path.abspath(os.path.join(os.path.dirname(__file__), '..'))
WEB = os.path.join(ROOT, 'web')
DATA = os.path.join(ROOT, 'data')
PORT = int(os.environ.get('OPS_DASH_PORT', '18080'))


class Handler(SimpleHTTPRequestHandler):
    def __init__(self, *args, **kwargs):
        SimpleHTTPRequestHandler.__init__(self, *args, directory=WEB, **kwargs)

    def do_GET(self):
        path = self.path.split('?', 1)[0]
        if path in ('/status.json', '/history.json'):
            name = 'status.json' if path.startswith('/status') else 'history.json'
            fpath = os.path.join(DATA, name)
            if not os.path.isfile(fpath):
                self.send_error(404, name + ' missing — run agent first')
                return
            try:
                with open(fpath, 'rb') as f:
                    body = f.read()
            except OSError as e:
                self.send_error(500, str(e))
                return
            self.send_response(200)
            self.send_header('Content-Type', 'application/json; charset=utf-8')
            self.send_header('Cache-Control', 'no-store')
            self.send_header('Content-Length', str(len(body)))
            self.end_headers()
            self.wfile.write(body)
            return
        return SimpleHTTPRequestHandler.do_GET(self)

    def log_message(self, fmt, *args):
        sys.stderr.write('[ops-dash] ' + (fmt % args) + '\n')


def main():
    if not os.path.isdir(WEB):
        sys.stderr.write('web dir missing: %s\n' % WEB)
        return 1
    httpd = ThreadingHTTPServer(('127.0.0.1', PORT), Handler)
    print('OPS dashboard: http://127.0.0.1:%s/' % PORT)
    print('status.json  -> %s' % os.path.join(DATA, 'status.json'))
    httpd.serve_forever()
    return 0


if __name__ == '__main__':
    sys.exit(main() or 0)
