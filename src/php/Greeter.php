<?php

declare(strict_types=1);

namespace DeploymentTest;

class Greeter
{
    /**
     * Returns a greeting string for the given name.
     *
     * @param string $name
     * @return string
     */
    public function greet(string $name): string
    {
        $name = trim($name);

        if ($name === '') {
            return 'Hello, stranger!';
        }

        return sprintf('Hello, %s!', $name);
    }

    /**
     * Returns the word count of a string.
     *
     * @param string $text
     * @return int
     */
    public function wordCount(string $text): int
    {
        $text = trim($text);

        if ($text === '') {
            return 0;
        }

        return str_word_count($text);
    }
}
