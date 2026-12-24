# Campus Events Manager

A PHP 8 application that stores events in a JSON file.

Built for CIT331 Web Technologies, Lab 9.

## How to run

Put this folder inside XAMPP htdocs, start Apache and open

http://localhost/cit331-lab9-campus-events/events.php

Student: Noraze Khan
Roll No: 24l-0064

## Task 5: delete and export

| Address | Status | What the page shows |
|---|---:|---|
| events.php | 200 | Events list |
| delete.php (GET) | 405 | Method Not Allowed message |
| nonexistent.php | 404 | Not Found page |
| data/events.json | 403 | Forbidden |
| export.php | 200 | CSV file downloads |

1. **Why must delete use POST?**

   Deleting changes data. POST prevents a simple link or browser prefetch from triggering the action.

2. **What do the two headers in export.php do?**

   Content-Type tells the browser the response is CSV. Content-Disposition makes the browser download it with a filename.

3. **Why does delete.php use basename() before unlink()?**

   It removes directory path parts so a malicious filename cannot be used to delete files outside the uploads folder.

4. **What does fputcsv do for a value that contains a comma?**

   It automatically quotes and formats the value so the comma stays inside one CSV cell.