const navigation = document.querySelector('.event-nav');
const menuToggle = navigation.querySelector('.event-menu-toggle');

const dropdown = navigation.querySelector('details');
const menu = navigation.querySelector('.event-menu');

function setMenuOpen(open) {
  if (!open) dropdown.open = false;
  navigation.classList.toggle('menu-expanded', open);
  menuToggle.setAttribute('aria-expanded', String(open));
  menuToggle.setAttribute('aria-label', open ? 'Close Menu' : 'Open Menu');
}
menuToggle.addEventListener('click', () => setMenuOpen(menuToggle.getAttribute('aria-expanded') === 'false'));
document.addEventListener('click', event => {
  if (menuToggle.contains(event.target) || dropdown.contains(event.target)) return;
  if (!menu.contains(event.target)) setMenuOpen(false);
  else dropdown.open = false;
});

document.addEventListener('keydown', event => {
  if (event.key !== 'Escape') return;
  if (dropdown.open) {
    dropdown.open = false;
    dropdown.querySelector('summary').focus();
  } else if (navigation.classList.contains('menu-expanded')) {
    setMenuOpen(false);
    menuToggle.focus();
  }
});

matchMedia('(min-width: 64rem)').addEventListener('change', () => setMenuOpen(false));

const date = document.querySelector('.hero-date > span');
if (date) {
  const dateText = date.textContent;
  date.setAttribute('role', 'img');
  date.setAttribute('aria-label', dateText);
  const letters = Array.from(dateText, character => {
    const letter = document.createElement('span');
    letter.className = 'date-letter';
    letter.setAttribute('aria-hidden', 'true');
    letter.textContent = character;
    return letter;
  });
  date.replaceChildren(...letters);

  if (!matchMedia('(prefers-reduced-motion: reduce)').matches) {
    const alphabet = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz!@#$%^&*()_+';
    const observer = new IntersectionObserver(entries => {
      if (!entries.some(entry => entry.isIntersecting)) return;
      observer.disconnect();
      let revealed = 0;
      const timer = setInterval(() => {
        revealed++;
        letters.forEach((letter, index) => {
          const decoded = index < revealed || dateText[index] === ' ';
          letter.classList.toggle('date-letter', decoded);
          letter.textContent = decoded ? dateText[index] : alphabet[Math.floor(Math.random() * alphabet.length)];
        });
        if (revealed >= letters.length) clearInterval(timer);
      }, 70);
    });
    observer.observe(date);
  }
}
