(function () {
    var root = document.documentElement;
    var stored = null;
    try {
        stored = localStorage.getItem('kizuna-lang');
    } catch (error) {
        stored = null;
    }
    var query = new URLSearchParams(location.search).get('lang');
    var language = [query, stored].find(function (value) {
        return value === 'id' || value === 'ja';
    }) || (/^ja/i.test(navigator.language || '') ? 'ja' : 'id');

    function apply(value) {
        root.lang = value;
        document.querySelectorAll('[data-lang]').forEach(function (button) {
            button.setAttribute('aria-pressed', button.getAttribute('data-lang') === value ? 'true' : 'false');
        });
    }

    apply(language);
    document.querySelectorAll('[data-lang]').forEach(function (button) {
        button.addEventListener('click', function () {
            apply(button.getAttribute('data-lang'));
            try {
                localStorage.setItem('kizuna-lang', button.getAttribute('data-lang'));
            } catch (error) {
                return;
            }
        });
    });
})();
