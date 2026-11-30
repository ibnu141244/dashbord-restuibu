const clock = document.getElementById('poli-clock');
const date = document.getElementById('poli-date');
const jakartaFormatter = (options) => new Intl.DateTimeFormat('id-ID', {
    timeZone: 'Asia/Jakarta',
    ...options,
});

function updateDateTime() {
    const now = new Date();
    clock.textContent = `${jakartaFormatter({ hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: false }).format(now)} WIB`;
    date.textContent = jakartaFormatter({ weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' }).format(now);
}

updateDateTime();
window.setInterval(updateDateTime, 1000);
