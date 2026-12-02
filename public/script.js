// Rainbow mode: toggles gradient classes on and off, and remembers the choice across pages.
const RAINBOW_TARGETS = [
    ['.navbar', 'rainbow'],
    ['.card', 'rainbow'],
    ['.sidebar', 'dark-rainbow'],
    ['.in-card', 'dark-rainbow'],
    ['.menu-link.active', 'dark-rainbow'],
    ['.nav-accordion.active', 'dark-rainbow'],
];

function setRainbow(on) {
    RAINBOW_TARGETS.forEach(([selector, cls]) => {
        document.querySelectorAll(selector).forEach(el => el.classList.toggle(cls, on));
    });
    const btn = document.getElementById('rainbow-btn');
    if (btn) {
        btn.classList.toggle('rainbow-on', on);
        btn.classList.toggle('rainbow-off', !on);
    }
    try { localStorage.setItem('rainbow', on ? '1' : '0'); } catch (e) {}
}

function rainbowMode() {
    const btn = document.getElementById('rainbow-btn');
    const isOn = btn ? btn.classList.contains('rainbow-on') : false;
    setRainbow(!isOn);
}

document.addEventListener('DOMContentLoaded', () => {
    let saved = null;
    try { saved = localStorage.getItem('rainbow'); } catch (e) {}
    if (saved === '1') setRainbow(true);
});

function submitSecurity() {

}
