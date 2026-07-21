document.addEventListener('DOMContentLoaded', () => {
    const toggles = document.querySelectorAll('.expand-toggle');

    toggles.forEach((toggle) => {
        toggle.addEventListener('click', () => {
            const targetId = toggle.getAttribute('data-target');
            const card = toggle.closest('.expandable-card');
            const content = document.getElementById(targetId);

            if (!card || !content) {
                return;
            }

            const isOpen = card.classList.contains('is-open');

            document.querySelectorAll('.expandable-card.is-open').forEach((openCard) => {
                if (openCard !== card) {
                    openCard.classList.remove('is-open');
                    const openToggle = openCard.querySelector('.expand-toggle');
                    const openContent = openCard.querySelector('.card-expand-content');

                    if (openToggle) {
                        openToggle.setAttribute('aria-expanded', 'false');
                    }

                    if (openContent) {
                        openContent.style.maxHeight = '0px';
                    }
                }
            });

            if (isOpen) {
                card.classList.remove('is-open');
                toggle.setAttribute('aria-expanded', 'false');
                content.style.maxHeight = '0px';
            } else {
                card.classList.add('is-open');
                toggle.setAttribute('aria-expanded', 'true');
                content.style.maxHeight = content.scrollHeight + 'px';
            }
        });
    });

    window.addEventListener('resize', () => {
        document.querySelectorAll('.expandable-card.is-open .card-expand-content').forEach((content) => {
            content.style.maxHeight = content.scrollHeight + 'px';
        });
    });
});