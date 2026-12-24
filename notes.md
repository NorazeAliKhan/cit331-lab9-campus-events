# Lab 9 notes

## Task 1: arrays

1. What does unset() leave behind in the keys of an indexed array?
   It removes the item but does not rearrange the remaining keys.

2. Why did array_filter print keys 2, 3, 4? How do I get a fresh list?
   Because array_filter preserves original keys. Use array_values() to reset them.

3. What is the PHP equivalent of JavaScript's map, filter and reduce?
   array_map(), array_filter(), and array_reduce().

4. What does usort need as its second argument, and what does <=> return?
   It needs a comparison function. The spaceship operator returns -1, 0, or 1.

5. Why is an array of records the same shape as JSON?
   Both can store multiple objects with named properties and values.


## Task 2: storage

1. **What does LOCK_EX do and why does a web application need it?**

   LOCK_EX locks the file while writing. It prevents two users from writing to the file at the same time and damaging the data.

2. **What does loadEvents return when the file is damaged? Why not let the error show?**

   It returns an empty array. This prevents the application from crashing and allows it to handle the problem safely.

3. **Why is the data folder blocked with .htaccess?**

   It prevents visitors from directly opening or downloading the JSON data file through a browser.

4. **What did the test page print for each row?**

   Events before: 6, Next ID: 7, Saved: yes, Events during test: 7, Event found: yes, Restored: yes, Events after: 6.

5. **What would happen to the data if two visitors saved at the same instant without a lock?**

   Their writes could overlap. One user's changes might overwrite the other's changes or damage the file.


## Task 3: list

| Address | Events shown |
|---|---:|
| category=Workshop | 2 |
| when=upcoming | 4 |
| when=past | 2 |
| q=lab | 2 |
| category=Talk&when=past | 0 |

1. **What does `use ($category, $when, $q, $today)` do in the filter function?**

   It allows the anonymous function to access these variables from outside the function.

2. **Why is the date compared as a string ("2027-01-12" < "2027-02-01") and why does this work?**

   Dates use YYYY-MM-DD format, so alphabetical string comparison also compares them in chronological order.

3. **Why are the flash messages looked up in an array instead of printed?**

   It prevents users from injecting harmful HTML or JavaScript through the URL. This helps prevent XSS attacks.

4. **Which array functions calculate the statistics?**

   array_filter(), array_column(), array_sum() and array_count_values().


## Task 4: add

1. **What is Post-Redirect-Get and which problem does it solve?**

   After a successful POST, the server redirects to a GET page. It prevents duplicate form submissions when the user refreshes.

2. **Which function validated the seats? What does it return for "ten"?**

   filter_var() with FILTER_VALIDATE_INT validates seats. It returns false for "ten".

3. **How is the date validated (two checks)?**

   DateTimeImmutable::createFromFormat() checks the date format and validity. A second check ensures the date is not in the past.

4. **What was the message when I changed the category value in DevTools?**

   Choose a category from the list.

5. **Where should text be escaped: when it is saved or when it is printed? Why?**

   Text should be escaped when printed, using e(). This prevents HTML and JavaScript from executing while preserving the original data.


## Task 6: Poster Upload

| Test | Result |
|---|---|
| Normal PNG/JPG | Accepted; random filename generated; thumbnail displayed |
| File over 1 MB | Rejected with size error |
| fake.jpg (really text) | Rejected as not a real image |
| Delete event with poster | Poster file removed from uploads folder |

1. **Why do we check the MIME type instead of trusting the file extension?**

   A file extension can be changed easily. MIME checking helps verify the actual file type.

2. **Why is a random filename generated?**

   It prevents filename conflicts and makes it harder to guess uploaded file names.

3. **Why do we use move_uploaded_file()?**

   It safely moves an uploaded temporary file to our uploads folder.


## Task 7: attack table

| # | What I did | What happened | Code that stopped it |
|---|---|---|---|
| 1 | Added an event title containing `<img src=x onerror=alert(1)>` | Displayed as text; no alert appeared. | `e()` function escapes HTML. |
| 2 | Opened `events.php?q=<script>alert(1)</script>` | Script was displayed as text; it did not execute. | `e()` function escapes the search value. |
| 3 | Opened `delete.php` directly in the browser. | Request was rejected with HTTP 405. | HTTP request method check in `delete.php`. |
| 4 | Submitted `delete.php` with `id=abc`. | Event was not deleted; invalid ID was rejected. | ID validation in `delete.php`. |
| 5 | Uploaded a 2 MB image. | Upload was rejected because it exceeded the size limit. | File size check in `add.php`. |
| 6 | Uploaded a text file renamed to `.png`. | Upload was rejected because it was not a real image. | MIME type and `getimagesize()` checks in `add.php`. |
| 7 | Opened `data/events.json` and `uploads/` in the browser. | Direct access was blocked and directory listing was refused. | `.htaccess` security rules. |
| 8 | Opened the API with `id=1 OR 1=1`. | Returned a 404 JSON error. | `FILTER_VALIDATE_INT` in `api/events.php`. |

Something I would still improve: I would add CSRF tokens to forms, a login system for admin pages, and use a proper database instead of a JSON file.
