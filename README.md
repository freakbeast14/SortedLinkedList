# SortedLinkedList PHP Library

A simple **singly-linked list** implementation in PHP that **keeps values automatically sorted**.  
Supports only one type of values per list: either **integers** or **strings**.

---

## Features

- Automatically maintains **ascending order** on insertion.
- Supports **int** or **string** values (not both in the same list).
- Provides **iteration** via `foreach`.
- Convert the list to an array using `toArray()`.
- Tracks the **number of items** in the list (`count()`).

---

## Installation

You can include the library in your project manually:

```php
require_once 'SortedLinkedList.php';
````

Or install via Composer if you package it.

---

## Usage

```php
<?php
require_once 'SortedLinkedList.php';

// Create a new sorted list
$list = new SortedLinkedList();

// Add integers (or strings, but not both)
$list->add(5);
$list->add(2);
$list->add(8);
$list->add(1);

// Iterate over the list
foreach ($list as $value) {
    echo $value . PHP_EOL;
}
// Output:
// 1
// 2
// 5
// 8

// Convert to array
$array = $list->toArray();

// Get count
echo "Total items: " . $list->count();
```

---

## Type Safety

* The list enforces a single type per instance:

  * Mixing integers and strings will throw an `InvalidArgumentException`.

---

## Internals

* Uses a **singly-linked node structure**.
* Insertion is O(N) since it traverses to find the correct position.
* Supports iteration without exposing internal node structure.

---

## Contributing

Contributions are welcome!

* Add more features like **remove**, **search**, or **reverse traversal**.
* Ensure **type consistency** remains enforced.
* Write **unit tests** for new features.

---

## License

MIT License