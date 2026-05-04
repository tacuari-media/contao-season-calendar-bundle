document.addEventListener("DOMContentLoaded", () => {
    document.querySelectorAll('.season-calendar__bar').forEach(bar => {
        const width = bar.style.width;
        bar.style.width = '0%';

        setTimeout(() => {
            bar.style.width = width;
        }, 200);
    });
});