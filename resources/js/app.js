import './bootstrap';

// Vanilla JS for UI Interactions (CSP-friendly / No Alpine)
document.addEventListener('DOMContentLoaded', () => {
    
    // --- 1. Dropdown Logic ---
    const dropdownContainers = document.querySelectorAll('.dropdown-container');
    dropdownContainers.forEach(container => {
        const trigger = container.querySelector('.dropdown-trigger');
        const menu = container.querySelector('.dropdown-menu');
        if (trigger && menu) {
            trigger.addEventListener('click', (e) => {
                e.stopPropagation();
                menu.classList.toggle('hidden');
            });
            document.addEventListener('click', () => menu.classList.add('hidden'));
            menu.addEventListener('click', (e) => e.stopPropagation());
        }
    });

    // --- 2. Mobile Menu Logic ---
    const mobileMenuButton = document.getElementById('mobile-menu-button');
    const mobileMenu = document.getElementById('mobile-menu');
    const hamburgerIcon = document.getElementById('hamburger-icon');
    const closeIcon = document.getElementById('close-icon');
    if (mobileMenuButton && mobileMenu) {
        mobileMenuButton.addEventListener('click', () => {
            const isHidden = mobileMenu.classList.contains('hidden');
            if (isHidden) {
                mobileMenu.classList.remove('hidden');
                hamburgerIcon?.classList.add('hidden');
                closeIcon?.classList.remove('hidden');
            } else {
                mobileMenu.classList.add('hidden');
                hamburgerIcon?.classList.remove('hidden');
                closeIcon?.classList.add('hidden');
            }
        });
    }

    // --- 3. Modal Logic ---
    const openModalButtons = document.querySelectorAll('[data-open-modal]');
    const closeModalButtons = document.querySelectorAll('[data-close-modal]');
    const modalBackdrops = document.querySelectorAll('.modal-backdrop');

    const closeModal = (modalId) => {
        const modal = document.getElementById(`modal-${modalId}`);
        if (modal) {
            modal.classList.add('hidden');
            document.body.classList.remove('overflow-y-hidden');
        }
    };

    openModalButtons.forEach(btn => {
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            const modalId = btn.getAttribute('data-open-modal');
            const modal = document.getElementById(`modal-${modalId}`);
            if (modal) {
                modal.classList.remove('hidden');
                document.body.classList.add('overflow-y-hidden');
            }
        });
    });

    closeModalButtons.forEach(btn => {
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            const modalId = btn.getAttribute('data-close-modal');
            closeModal(modalId);
        });
    });

    modalBackdrops.forEach(backdrop => {
        backdrop.addEventListener('click', () => {
            const modalId = backdrop.getAttribute('data-modal');
            closeModal(modalId);
        });
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            document.querySelectorAll('.modal-container:not(.hidden)').forEach(modal => {
                const id = modal.id.replace('modal-', '');
                closeModal(id);
            });
        }
    });

    // --- 4. Logout Logic ---
    const logoutLinks = document.querySelectorAll('.logout-link');
    logoutLinks.forEach(link => {
        link.addEventListener('click', (e) => {
            e.preventDefault();
            const form = link.closest('form');
            if (form) {
                form.submit();
            }
        });
    });

    // --- 5. Flash Message Removal ---
    const flashCloseButtons = document.querySelectorAll('[onclick^="this.parentElement.remove()"]');
    flashCloseButtons.forEach(btn => {
        btn.removeAttribute('onclick');
        btn.addEventListener('click', () => btn.parentElement.remove());
    });
});
