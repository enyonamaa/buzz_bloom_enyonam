// js/password-strength.js
// Password strength bar.
// AI Contribution: 30%
// Independent Contribution: 70%
// AI-assisted sections: live strength bar and rule checklist that update while typing
// Independently developed: the password rules and the labels shown

(function () {
    var input = document.getElementById('password');
    var meter = document.getElementById('pw-meter');
    var rules = document.getElementById('password-rules');
    if (!input || !meter || !rules) {
        return;
    }

    var fill = meter.querySelector('.pw-meter-fill');
    var label = meter.querySelector('.pw-meter-label');

    // Password rules
    var tests = {
        length: function (p) { return p.length >= 8; },
        upper: function (p) { return /[A-Z]/.test(p); },
        lower: function (p) { return /[a-z]/.test(p); },
        digit: function (p) { return /[0-9]/.test(p); },
        special: function (p) { return /[^A-Za-z0-9]/.test(p); }
    };
    var total = Object.keys(tests).length;

    // Label for each number of rules met
    var levels = [
        ['', ''],
        ['weak', 'Too weak'],
        ['weak', 'Too weak'],
        ['fair', 'Getting there'],
        ['good', 'Almost there'],
        ['strong', 'Strong: meets every rule']
    ];

    function update() {
        var password = input.value;
        var met = 0;

        rules.querySelectorAll('li').forEach(function (item) {
            var ok = tests[item.dataset.rule](password);
            item.classList.toggle('met', ok);
            if (ok) {
                met++;
            }
        });

        var level = password === '' ? levels[0] : levels[met];
        meter.className = 'pw-meter' + (level[0] ? ' pw-' + level[0] : '');
        fill.style.width = (password === '' ? 0 : (met / total) * 100) + '%';
        label.textContent = level[1];
    }

    meter.hidden = false;
    rules.classList.add('pw-rules-live');
    input.addEventListener('input', update);
    update();
})();
