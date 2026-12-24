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