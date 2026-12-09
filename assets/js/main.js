function copyPhone() {
    const phone = "+7 900 000 00 00";
    navigator.clipboard.writeText(phone)
        .then(() => alert("Номер скопирован: " + phone));
}

document.querySelectorAll(".city-item").forEach(item => {
    item.addEventListener("click", function () {
        let city = this.dataset.city;
        document.getElementById("cityBtn").textContent = "г. " + city;
    });
});



(function () {
    const phone = document.getElementById('phone');
    if (!phone) return;

    phone.addEventListener('keydown', function (e) {
        const allowed = [
            'Backspace', 'ArrowLeft', 'ArrowRight', 'Delete', 'Tab'
        ];
        if (allowed.includes(e.key)) return;
        if ((e.ctrlKey || e.metaKey) && (e.key === 'v' || e.key === 'V')) return;
        if (!/\d/.test(e.key)) {
            e.preventDefault();
        }
    });

    function formatNumber(value) {
        const digits = value.replace(/\D/g, '').slice(0, 10);

        if (digits.length === 0) return '';

        const a = digits.slice(0, 3);
        const b = digits.slice(3, 6);
        const c = digits.slice(6, 8);
        const d = digits.slice(8, 10);

        let res = '';
        if (digits.length <= 3) {
            res += "(" + a;
        } else {
            res += "(" + a + ") ";
        }
        if (b) res += b;
        if (c) res += '-' + c;
        if (d) res += '-' + d;

        return res;
    }

    phone.addEventListener('input', function () {
        const prev = phone.value;
        const formatted = formatNumber(prev);
        phone.value = formatted;
    });

    phone.addEventListener('paste', function (e) {
        e.preventDefault();
        const text = (e.clipboardData || window.clipboardData).getData('text') || '';
        const digits = text.replace(/\D/g, '').slice(0, 10);
        phone.value = formatNumber(digits);
    });

    phone.setAttribute('maxlength', '18');
})();

function scrollToForm() {
    const form = document.getElementById("callbackForm");
    if (!form) return;

    const rect = form.getBoundingClientRect();
    const formY = rect.top + window.pageYOffset;
    const viewportHeight = window.innerHeight;
    const formHeight = rect.height;

    const targetY = formY - (viewportHeight / 2) + (formHeight / 2);

    window.scrollTo({
        top: targetY,
        behavior: "smooth"
    });
}
