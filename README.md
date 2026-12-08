# Curl_Bruteforce_Auth 

A Bash-based authentication testing tool designed for a local PHP login application.

This project demonstrates how HTTP POST requests can be used to test a PHP login form using a password wordlist and `curl`.

The project includes a PHP authentication application and a Bash script that automates login testing in a controlled lab environment.

---

##  Project Structure

```text
Curl_Bruteforce_Auth/
│
├── login.php
├── dashboard.php
├── logout.php
├── login_test.sh
└── README.md
```

### Files Description

| File | Description |
|---|---|
| `login.php` | PHP login page and authentication logic. |
| `dashboard.php` | Protected page displayed after successful authentication. |
| `logout.php` | Handles user logout and session termination. |
| `bruteforce.sh` | Bash script for HTTP POST authentication testing. |
| `README.md` | Project documentation. |

---

##  Requirements

Make sure the following tools are installed:

- Linux (Kali Linux, Ubuntu, Debian, etc.)
- PHP
- cURL
- Bash

Install the required packages on Kali Linux or Debian:

```bash
sudo apt update
sudo apt install php php-cli curl git -y
```

Verify the installations:

```bash
php --version
curl --version
git --version
```

---

##  Download the Project

Clone the repository from GitHub:

```bash
git clone https://github.com/S4m1X/Curl_Bruteforce_Auth.git
```

Navigate to the project directory:

```bash
cd Curl_Bruteforce_Auth
```

Alternatively, download the repository as a ZIP archive from GitHub and extract it.

---

## 🚀 Start the PHP Development Server

PHP includes a built-in development server, so you don't need Apache or Nginx for this lab.

From the project directory, execute:

```bash
php -S 127.0.0.1:8000
```

The server will be available at:

```text
http://127.0.0.1:8000
```

Open your browser and visit:

```text
http://127.0.0.1:8000/login.php
```

You should now see the PHP login page.

**Important:** Keep the terminal running while using the application. Press `CTRL + C` to stop the PHP server.

---

## 🔐 Configure the Bash Script

Give execution permission to the script:

```bash
chmod +x bruteforce.sh
```

Make sure your wordlist exists and contains one password per line.

Example `wordlist.txt`:

```text
password123
admin123
test123
welcome123
```

---

##  Run the Authentication Test

Only run this test against your own local application or an environment for which you have explicit authorization.

The script accepts three arguments:

```bash
bash bruteforce.sh <[URL]> <username> <list_passwords.txt>
```

Example for the local PHP lab:

```bash
bash bruteforce.sh http://127.0.0.1:8000/login.php admin wordlist.txt
```

### Script Parameters

| Parameter | Description |
|---|---|
| `URL` | Address of the PHP login page. |
| `USERNAME` | Username used for authentication testing. |
| `WORDLIST` | File containing the passwords to test. |

---

##  Understanding the Output

### Successful authentication

```text
[*] Test: password123
[+] SUCCESS: password123
```

The script detected the word `welcome` in the HTTP response.

### No successful authentication

```text
[*] Test: password123
[*] Test: admin123
[*] Test: test123
[-] Aucun mot de passe trouvé.
```

No password produced a response containing the expected success indicator.

---

##  How Does the Script Work?

The script uses several Bash and cURL features:

1. **Argument validation:** Checks that the URL and wordlist are provided.
2. **Wordlist validation:** Checks whether the wordlist exists and is readable.
3. **Password iteration:** Reads the wordlist line by line.
4. **HTTP POST request:** Sends the username and password to the PHP login page.
5. **Response analysis:** Searches the returned HTML for the word `welcome`.
6. **Result reporting:** Displays a success or failure message.

### Important Commands

```bash
curl -s -L -b "" -X POST
```

- `-s`: Silent mode.
- `-L`: Follows HTTP redirects.
- `-b ""`: Sends an empty cookie configuration.
- `-X POST`: Uses the HTTP POST method.
- `--data-urlencode`: Encodes the submitted form parameters.

---




