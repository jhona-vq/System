// AOS init
AOS.init({ duration: 800, once: true });

//Navbar shrink on scroll + back-to-top
const nav = document.querySelector('.navbar');
const toTop = document.getElementById('toTop');
window.addEventListener('scroll', () => {
    nav.classList.toggle('scrolled', window.scrollY > 10);
    toTop.classList.toggle('scrolled', window.scrollY > 350);
});
toTop.addEventListener('click', () => window.scrollTo({ top:0, behavior:'smooth'}));

//Theme toggle with localStorage
const body = document.body;
const themeToggle =document.getElementById('themeToggle');
const modeIcon = document.getElementById('modeIcon');

const setMode = (dark) => {
    body.classList.toggle('theme-dark', dark);
    modeIcon.className = dark ? 'bi bi-brightness-high' : 'bi bi-moon-stars';
    localStorage.setItem('bsms_theme', dark ? 'dark' : 'light');
};
//init form storage / prefers-colo-scheme
const stored = localStorage.getItem('bsms_theme');
if(stored){ setMode(stored === 'dark'); }
else{
    const prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
    setMode(prefersDark);
}
themeToggle.addEventListener('click', () =>
setMode(!body.classList.contains('theme-dark')));

//Simple contact form front-end feedback (placeholder only)
const form = document.getElementById('contactForm');
form.addEventListener('submit', (e) => {
    e.preventDefault();
    if(!form.checkValidity()){
        form.classList.add('was-validated');
        return;
    }
    const toast = document.createElement('div');
    toast.className = 'toast align-items-center text-bg-success border-0 position-fixed bottom-0 end-0 m-3';
    toast.setAttribute('role', 'alert');
    toast.innerHTML = `
        <div class="d-flex">
            <div class="toast-body"><i class="bi bi-check-circle me-1"></i>
            Message sent! We will get back to you soon.</div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>`;
            document.body.appendChild(toast);
            const t = new bootstrap.Toast(toast, { delay: 2500 });
            t.show();
            t._element.addEventListener('hidden.bs.toast', ()=> toast.remove());
            form.reset();
});