{{--
    Password Strength Meter partial.
    Usage: @include('partials.password-strength', ['inputId' => 'password'])
    Requires: Font Awesome (for eye icon). Vanilla JS, no extra dependencies.
--}}
@php $inputId = $inputId ?? 'password'; @endphp

<style>
.pwd-wrapper { position: relative; }
.pwd-toggle {
    position: absolute; right: 12px;
    cursor: pointer; color: #888; background: none; border: none; padding: 0; font-size: 15px; z-index: 10;
}
.pwd-toggle:hover { color: #333; }
.pwd-strength-bar {
    display: flex; gap: 4px; margin-top: 6px;
}
.pwd-strength-bar span {
    flex: 1; height: 4px; border-radius: 2px; background: #e0e0e0;
    transition: background 0.3s;
}
.pwd-strength-bar.weak   span:nth-child(1)                  { background: #e74c3c; }
.pwd-strength-bar.medium span:nth-child(1),
.pwd-strength-bar.medium span:nth-child(2)                  { background: #f39c12; }
.pwd-strength-bar.strong span:nth-child(1),
.pwd-strength-bar.strong span:nth-child(2),
.pwd-strength-bar.strong span:nth-child(3)                  { background: #2ecc71; }
.pwd-strength-label {
    font-size: 11px; margin-top: 3px; font-weight: 600; letter-spacing: 0.3px;
}
.pwd-strength-label.weak   { color: #e74c3c; }
.pwd-strength-label.medium { color: #f39c12; }
.pwd-strength-label.strong { color: #2ecc71; }
.pwd-rules {
    font-size: 11px; color: #888; margin-top: 4px; line-height: 1.6;
}
.pwd-rules span { display: inline-block; margin-right: 8px; }
.pwd-rules span.ok  { color: #2ecc71; }
.pwd-rules span.bad { color: #ccc; }
</style>

<script>
(function() {
    function initStrength(inputId) {
        var input = document.getElementById(inputId);
        if (!input) return;

        // Find the best container: form-floating > pwd-wrapper > input parent
        var container = input.closest('.form-floating') || input.closest('.pwd-wrapper') || input.parentElement;
        container.style.position = 'relative';

        // Determine if inside form-floating (has floating label → input has top padding ~26px, height ~58px)
        var inFloating = input.closest('.form-floating') !== null;

        // Eye toggle button — vertically centred inside the visible input area
        var toggle = document.createElement('button');
        toggle.type = 'button';
        toggle.className = 'pwd-toggle';
        toggle.innerHTML = '<i class="fa fa-eye"></i>';
        toggle.setAttribute('tabindex', '-1');
        // form-floating inputs are ~58px tall; plain inputs ~38px
        toggle.style.top  = inFloating ? '50%' : '50%';
        toggle.style.transform = 'translateY(-50%)';
        toggle.onclick = function() {
            var isText = input.type === 'text';
            input.type = isText ? 'password' : 'text';
            toggle.innerHTML = isText ? '<i class="fa fa-eye"></i>' : '<i class="fa fa-eye-slash"></i>';
        };
        container.appendChild(toggle);

        // Add right padding so text doesn't overlap eye icon
        input.style.paddingRight = '38px';

        // Strength bar — insert after the outermost container (form-floating or pwd-wrapper)
        var outerContainer = input.closest('.form-floating') || input.closest('.pwd-wrapper') || input.parentElement;

        var bar = document.createElement('div');
        bar.className = 'pwd-strength-bar';
        bar.innerHTML = '<span></span><span></span><span></span>';

        var label = document.createElement('div');
        label.className = 'pwd-strength-label';

        var rules = document.createElement('div');
        rules.className = 'pwd-rules';

        outerContainer.after(bar);
        bar.after(label);
        label.after(rules);

        input.addEventListener('input', function() {
            var val = input.value;
            var score = 0;
            var hasLen    = val.length >= 8;
            var hasUpper  = /[A-Z]/.test(val);
            var hasLower  = /[a-z]/.test(val);
            var hasNum    = /[0-9]/.test(val);
            var hasSymbol = /[^A-Za-z0-9]/.test(val);

            if (hasLen)    score++;
            if (hasUpper)  score++;
            if (hasLower)  score++;
            if (hasNum)    score++;
            if (hasSymbol) score++;

            bar.className = 'pwd-strength-bar';
            label.className = 'pwd-strength-label';

            if (!val.length) {
                label.textContent = '';
                rules.innerHTML = '';
                return;
            }

            if (score <= 2) {
                bar.classList.add('weak');
                label.classList.add('weak');
                label.textContent = 'Weak';
            } else if (score <= 3) {
                bar.classList.add('medium');
                label.classList.add('medium');
                label.textContent = 'Medium';
            } else {
                bar.classList.add('strong');
                label.classList.add('strong');
                label.textContent = 'Strong';
            }

            rules.innerHTML =
                '<span class="' + (hasLen    ? 'ok' : 'bad') + '">' + (hasLen    ? '✓' : '✗') + ' 8+ chars</span>' +
                '<span class="' + (hasUpper  ? 'ok' : 'bad') + '">' + (hasUpper  ? '✓' : '✗') + ' Uppercase</span>' +
                '<span class="' + (hasNum    ? 'ok' : 'bad') + '">' + (hasNum    ? '✓' : '✗') + ' Number</span>' +
                '<span class="' + (hasSymbol ? 'ok' : 'bad') + '">' + (hasSymbol ? '✓' : '✗') + ' Symbol</span>';
        });
    }

    document.addEventListener('DOMContentLoaded', function() {
        initStrength('{{ $inputId }}');
    });
})();
</script>
