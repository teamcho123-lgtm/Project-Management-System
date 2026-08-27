
const avatar = document.getElementById('userAvatar');
const dropdown = document.getElementById('userDropdown');

avatar.addEventListener('click', () => {
    dropdown.classList.toggle('show');
});

// Ẩn dropdown nếu click ra ngoài
window.addEventListener('click', (e) => {
    if (!avatar.contains(e.target) && !dropdown.contains(e.target)) {
        dropdown.classList.remove('show');
    }
});
