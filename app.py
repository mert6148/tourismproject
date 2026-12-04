# app.py

from flask import Flask
from flask_sieve import Sieve, validate
from .app_requests import RegisterRequest

app = Flask(__name__)
Sieve(app)

@app.route('/', methods=('POST'))
@validate(RegisterRequest)
def register():
    return 'Registered!'

app.run()
