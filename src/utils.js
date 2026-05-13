/**
 * Returns the page title from a heading element's text content.
 *
 * @param {HTMLElement|null} el
 * @returns {string}
 */
export const getHeadingText = (el) => {
  if (!el || typeof el.textContent !== 'string') return '';
  return el.textContent.trim();
};

/**
 * Formats a greeting string for a given name.
 *
 * @param {string} name
 * @returns {string}
 */
export const formatGreeting = (name) => {
  if (!name || typeof name !== 'string') return 'Hello, stranger!';
  return `Hello, ${name.trim()}!`;
};
