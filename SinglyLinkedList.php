<?php

declare(strict_types=1);

/**
 * Class Node
 * Represents a node in a singly linked list.
 */
class Node {
    public int|string $value;
    public ?Node $next = null;

    public function __construct(int|string $value) {
        $this->value = $value;
    }
}

/**
 * Class SortedLinkedList
 * A singly linked list that keeps its values sorted automatically.
 */
class SortedLinkedList implements IteratorAggregate {
    private ?Node $head = null;
    private ?string $type = null;
    private int $count = 0;

    /**
     * Add a new value into the sorted linked list.
     */
    public function add(int|string $value): void
    {
        // Set type on first insertion
        if ($this->type === null) {
            $this->type = is_int($value) ? 'int' : 'string';
        }

        // Enforce type consistency
        if (($this->type === 'int' && !is_int($value)) ||
            ($this->type === 'string' && !is_string($value))) {
            throw new InvalidArgumentException("All values must be of type either string or int.");
        }

        $newNode = new Node($value);

        // Empty list or insert at beginning
        if ($this->head === null || $this->compare($value, $this->head->value) <= 0) {
            $newNode->next = $this->head;
            $this->head = $newNode;
            $this->count++;
            return;
        }

        // Insert in middle or end
        $current = $this->head;
        while ($current->next !== null && $this->compare($value, $current->next->value) > 0) {
            $current = $current->next;
        }

        $newNode->next = $current->next;
        $current->next = $newNode;
        $this->count++;
    }

    /**
     * Return the number of items in the list.
     */
    public function count(): int
    {
        return $this->count;
    }

    /**
     * Get all values as an array.
     */
    public function toArray(): array
    {
        $result = [];
        $current = $this->head;
        while ($current !== null) {
            $result[] = $current->value;
            $current = $current->next;
        }
        return $result;
    }

    /**
     * Implement iterator to allow foreach traversal.
     */
    public function getIterator(): Traversable
    {
        $current = $this->head;
        while ($current !== null) {
            yield $current->value;
            $current = $current->next;
        }
    }

    /**
     * Helper function for comparing int or string values.
     */
    private function compare(int|string $a, int|string $b): int
    {
        if (is_int($a) && is_int($b)) {
            return $a <=> $b;
        }
        return strcmp((string)$a, (string)$b);
    }
}

// ------------------------
// Example usage:
// $list = new SortedLinkedList();
// $list->add(5);
// $list->add(2);
// $list->add(8);
// $list->add(1);

// foreach ($list as $value) {
//     echo $value . PHP_EOL;
// }

// Output:
// 1
// 2
// 5
// 8