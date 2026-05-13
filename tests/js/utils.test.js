import { describe, it, expect } from 'vitest';
import { getHeadingText, formatGreeting } from '../../src/utils.js';

describe('getHeadingText', () => {
  it('returns trimmed text content from a heading element', () => {
    const el = { textContent: '  It Works!  ' };
    expect(getHeadingText(el)).toBe('It Works!');
  });

  it('returns empty string for null', () => {
    expect(getHeadingText(null)).toBe('');
  });

  it('returns empty string when textContent is not a string', () => {
    expect(getHeadingText({ textContent: 42 })).toBe('');
  });
});

describe('formatGreeting', () => {
  it('returns a greeting for a valid name', () => {
    expect(formatGreeting('Mark')).toBe('Hello, Mark!');
  });

  it('trims whitespace from the name', () => {
    expect(formatGreeting('  Alice  ')).toBe('Hello, Alice!');
  });

  it('returns fallback for empty string', () => {
    expect(formatGreeting('')).toBe('Hello, stranger!');
  });

  it('returns fallback for null', () => {
    expect(formatGreeting(null)).toBe('Hello, stranger!');
  });

  it('returns fallback for non-string input', () => {
    expect(formatGreeting(123)).toBe('Hello, stranger!');
  });
});
