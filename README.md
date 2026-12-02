# Web Technologies Lab Programs

A collection of Web Technologies laboratory programs (Lab 2 through Lab 9) covering XML with AJAX, PHP server-side scripting, Java Servlets with Cookies, JSP with Oracle JDBC, and JavaScript client-side form validation.

## Lab Programs List (Lab 2 – Lab 9)

| Lab No. | Title | Folder |
| --- | --- | --- |
| Lab 2 | Displaying XML Contents in an HTML Document | `Lab-2-XML/` |
| Lab 3 | Printing Prime Numbers in PHP (1–50) | `Lab-3-PHP-Prime-Numbers/` |
| Lab 4 | String Functions in PHP | `Lab-4-PHP-String-Functions/` |
| Lab 5 | Merging and Sorting Arrays in PHP | `Lab-5-PHP-Array-Merging-Sorting/` |
| Lab 6 | File Handling Operations in PHP | `Lab-6-PHP-File-Handling/` |
| Lab 7 | Dynamic Web Pages using Servlets and Cookies | `Lab-7-Servlets-and-Cookies/` |
| Lab 8 | Dynamic Web Pages using JSP and JDBC | `Lab-8-JSP-and-JDBC/` |
| Lab 9 | Validating HTML Form using JavaScript | `Lab-9-JavaScript-Form-Validation/` |

## Technologies Used

- **Frontend:** HTML5, CSS3, JavaScript, XML, AJAX (`XMLHttpRequest`)
- **Server-Side Scripting:** PHP
- **Java Web Technologies:** Java Servlets (`javax.servlet.*`), JSP (JavaServer Pages), JDBC
- **Database:** Oracle Database (11g / 12c / XE)

## Folder Structure

```text
WT-Lab-Programs/
│
├── Lab-2-XML/
│   ├── users.xml
│   └── index.html
│
├── Lab-3-PHP-Prime-Numbers/
│   └── prime.php
│
├── Lab-4-PHP-String-Functions/
│   └── string_functions.php
│
├── Lab-5-PHP-Array-Merging-Sorting/
│   └── array_sort.php
│
├── Lab-6-PHP-File-Handling/
│   └── file_handling.php
│
├── Lab-7-Servlets-and-Cookies/
│   ├── LoginForm.html
│   ├── LoginServlet.java
│   ├── LoginSuccess.java
│   └── web.xml
│
├── Lab-8-JSP-and-JDBC/
│   ├── Login.html
│   ├── validateLogin.jsp
│   └── schema.sql
│
├── Lab-9-JavaScript-Form-Validation/
│   └── signup.html
│
└── README.md
```

## Required Software

- **Web Browser:** Google Chrome, Microsoft Edge, or Mozilla Firefox
- **XAMPP** (Apache HTTP Server + PHP) — for Labs 2, 3, 4, 5, and 6
- **JDK (Java Development Kit)** & **Apache Tomcat 9** (uses `javax.servlet.*`) — for Labs 7 and 8
- **Oracle Database** (e.g., Oracle XE / 11g / 12c) and **Oracle JDBC Driver (`ojdbc*.jar`)** — for Lab 8

## How to Execute

### 1. HTML + XML Program (Lab 2)
`XMLHttpRequest` requires an HTTP server (opening `index.html` directly via `file://` may fail due to browser CORS restrictions).
1. Copy `Lab-2-XML/` into `C:\xampp\htdocs\`.
2. Start **Apache** in the XAMPP Control Panel.
3. Open `http://localhost/Lab-2-XML/index.html` in your browser and enter a User ID (`1` to `10`).

### 2. PHP Programs (Labs 3 – 6)
1. Copy the lab folder (or `.php` file) into `C:\xampp\htdocs\`.
2. Start **Apache** in the XAMPP Control Panel.
3. Open the corresponding URL in your browser:
   - Lab 3: `http://localhost/Lab-3-PHP-Prime-Numbers/prime.php`
   - Lab 4: `http://localhost/Lab-4-PHP-String-Functions/string_functions.php`
   - Lab 5: `http://localhost/Lab-5-PHP-Array-Merging-Sorting/array_sort.php`
   - Lab 6: `http://localhost/Lab-6-PHP-File-Handling/file_handling.php` (creates `my_file.txt` and `file2.txt` in the same folder)

### 3. Java Servlets & Cookies (Lab 7)
1. Create a web application folder inside Tomcat, e.g., `<TOMCAT_HOME>\webapps\DynamicServlet\`.
2. Copy `LoginForm.html` into `DynamicServlet\`.
3. Create `DynamicServlet\WEB-INF\classes\` and copy `web.xml` into `DynamicServlet\WEB-INF\`.
4. Compile the servlet `.java` files against Tomcat's `servlet-api.jar`:
   ```bash
   javac -cp "<TOMCAT_HOME>\lib\servlet-api.jar" -d "<TOMCAT_HOME>\webapps\DynamicServlet\WEB-INF\classes" LoginServlet.java LoginSuccess.java
   ```
5. Start Tomcat (`startup.bat` / `startup.sh`) and open `http://localhost:8080/DynamicServlet/LoginForm.html`.
6. Valid test credentials from `web.xml`:
   - Username: `indhu`, Password: `indhu`, Card ID: `111111` (also `abc`/`abc`/`222222`, `xyz`/`xyz`/`333333`).

### 4. JSP & Oracle JDBC (Lab 8)
1. Ensure Oracle Database is running and execute the `CREATE TABLE` statements in `Lab-8-JSP-and-JDBC/schema.sql`, then insert sample records into `users` and `book_catalogue`.
2. Update `dbURL`, `dbUser`, and `dbPassword` in `validateLogin.jsp` if needed (defaults: `jdbc:oracle:thin:@localhost:1521:xe`, `system`, `tiger`).
3. Create `<TOMCAT_HOME>\webapps\MyJspProject\WEB-INF\lib\` and place the Oracle JDBC driver (`ojdbc*.jar`) inside `WEB-INF\lib\`.
4. Copy `Login.html` and `validateLogin.jsp` into `MyJspProject\`.
5. Start Tomcat and open `http://localhost:8080/MyJspProject/Login.html` (or your configured Tomcat port).

### 5. JavaScript Form Validation (Lab 9)
1. Open `Lab-9-JavaScript-Form-Validation/signup.html` directly in any modern web browser.

