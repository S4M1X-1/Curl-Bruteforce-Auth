# Curl-Bruteforce-Auth
A small Bash script to test a list of passwords against an HTTP POST login form, written as a learning exercise for authenticated lab environments (e.g. DVWA, custom PHP labs, local test servers).

 Educational use only. Only run this against systems you own or are explicitly authorized to test (your own lab, a CTF, a pentest with written permission). Running this against a system you don't own or don't have permission to test is illegal in most countries.

What it does

The script sends repeated HTTP POST requests to a login endpoint, one password per line from a wordlist, and checks the server's response for a success indicator (by default, the word "welcome" appearing in the page returned after login).

It handles:

Following the post-login redirect (-L) to actually reach the authenticated page (e.g. dashboard.php)
Keeping the PHP session cookie alive between the redirect hops (-b "" enables curl's cookie engine)
Stripping stray \r characters from wordlists saved with Windows line endings
Requirements
bash
curl
php (to run the local test lab — see below)
The test lab

This repo includes a minimal PHP login lab to test the script against:

`
├── bruteforce.sh. 
├── login.php       # login form + authentication check. 
├── dashboard.php   # protected page shown after a successful login. 
├── logout.php      # destroys the session and returns to login.php. 
└── README.md. 
`

login.php — displays the login form and handles the POST request. On a correct username/password, it starts a PHP session and redirects (302) to dashboard.php. On failure, it reloads the form with an error message.
dashboard.php — a protected page, only reachable with a valid session. Displays "Welcome, <username>!" and a confirmation that authentication succeeded.
logout.php — destroys the current PHP session and redirects back to login.php.
Launching the lab server

PHP ships with a built-in development server, enough to run this lab locally without Apache or Nginx:

bash
php -S 127.0.0.1:8000

Run this from the directory containing login.php, dashboard.php and logout.php. The lab will then be reachable at:

http://127.0.0.1:8000/login.php

Leave this command running in its own terminal while you run bruteforce.sh against it from another terminal.

Usage
bash
./bruteforce.sh <LOGIN_URL> <USERNAME> <WORDLIST>
Argument	Description	Default
LOGIN_URL	Full URL of the login form's POST endpoint	(required)
USERNAME	Username to test	admin
WORDLIST	Path to a text file with one password per line	(required)
Example
bash
./bruteforce.sh "http://127.0.0.1:8000/login.php" "admin" "wordlist.txt"

Sample output:

[*] Test: 123456
[*] Test: password
[*] Test: qwerty
[+] SUCCESS: qwerty
How it works
Reads the wordlist line by line.
For each password, sends a POST request with username and password fields, url-encoded.
Follows any redirect the server sends after login (-L), so the final response body is the actual post-login page, not just a redirect header.
Keeps the session cookie set at login so the redirected page recognizes the authenticated session (-b "").
Checks the response body for the string welcome (case-insensitive). If found, the script reports success and stops; otherwise it moves to the next password.
If the wordlist is exhausted with no match, it reports failure and exits with status 1.
Customizing the success condition

Not every login page says "welcome". Open the target page manually first to see what a successful login actually looks like:

bash
curl -s -L -b "" -X POST \
    --data-urlencode "username=admin" \
    --data-urlencode "password=<known_correct_password>" \
    "http://127.0.0.1:8000/login.php"

Then adjust the grep -qi "welcome" line in the script to match whatever string, header, or HTTP status code actually indicates success on your target (e.g. a different keyword, a Location: header, or a specific HTTP status).

Limitations
No rate-limiting or delay between requests — add a sleep in the loop if the target has brute-force protection or you want to be gentler on the server.
No CSRF token handling — if the target login form requires a CSRF token, you'll need to fetch it first and include it in the POST data.
Single-threaded — tests passwords sequentially, not in parallel.
License

MIT — use, modify and share freely.
