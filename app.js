(() => {
  const note = document.querySelector('[data-note]');
  const count = document.querySelector('[data-count]');

  if (note && count) {
    const updateCount = () => { count.textContent = String(note.value.length); };
    note.addEventListener('input', updateCount);
    updateCount();
  }
})();
