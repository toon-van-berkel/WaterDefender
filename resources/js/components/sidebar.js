export const updateSidebarHeight = (sidebar, header, footer) => {
    if (!sidebar || !header || !footer) return;

    if (window.innerWidth <= 768) {
        sidebar.style.removeProperty('--sidebar-height');
        return;
    }

    const top = header.getBoundingClientRect().bottom;
    const bottom = Math.min(window.innerHeight, footer.getBoundingClientRect().top);

    const height = `${Math.max(0, Math.floor(bottom - top))}px`;

    if (sidebar.style.getPropertyValue('--sidebar-height') !== height) {
        sidebar.style.setProperty('--sidebar-height', height);
    }
};
