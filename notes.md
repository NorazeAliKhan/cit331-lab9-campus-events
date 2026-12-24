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
