// SweetTreats client-side JavaScript (external file, linked from every page via php/footer.php).
// Contains: Regular Expressions for form validation, Error Handling (try/catch/finally,
// custom errors, global handlers) and the page interactivity (events).
// Server-side validation in PHP remains the real security check.

// ---------- Regular Expressions ----------
var PATTERNS = {
    // name@domain.tld (no spaces, exactly one @, a dot in the domain)
    email: /^[^\s@]+@[^\s@]+\.[A-Za-z]{2,}$/,
    // password: 6 to 72 characters (72 is the PHP bcrypt limit)
    password: /^.{6,72}$/,
    // full name: letters, spaces and . ' - only, 3 to 100 characters
    fullName: /^\p{L}[\p{L} '.\-]{2,99}$/u,
    // recipe name: starts with a letter or digit, then letters, digits, spaces and - ' & . , ( )
    recipeName: /^[\p{L}\p{N}][\p{L}\p{N} '&.,()\-]{1,149}$/u,
    // search text: letters, digits, spaces and - ' only (no < > ; or other symbols)
    searchText: /^[\p{L}\p{N} '\-]{1,150}$/u,
    // long text (ingredients / steps): at least one letter or digit somewhere
    longText: /[\p{L}\p{N}]/u
};
var MESSAGES = {
    email: 'Enter a valid email address, for example name@example.com.',
    password: 'Password must be at least 6 characters (maximum 72).',
    fullName: 'Name must be 3 to 100 characters: letters, spaces and . \' - only.',
    recipeName: 'Use letters, numbers, spaces and - \' & . , ( ) only (2 to 150 characters).',
    searchText: 'Use letters, numbers, spaces, - and \' only.',
    longText: 'Please write some text (letters or numbers).'
};
// Which pattern checks which field (matched by the field id).
var FIELD_RULES = { full_name: 'fullName', email: 'email', password: 'password', name: 'recipeName', q: 'searchText', ingredients: 'longText', steps: 'longText' };

// ---------- Error Handling ----------
// A custom error type for problems that happen inside this script.
function SweetTreatsError(message, part) {
    this.name = 'SweetTreatsError';
    this.message = message;
    this.part = part;
}
SweetTreatsError.prototype = Object.create(Error.prototype);
SweetTreatsError.prototype.constructor = SweetTreatsError;

// Show a friendly message at the top of the page instead of failing silently.
function reportProblem(message) {
    try {
        var box = document.getElementById('jsProblem');
        if (!box) {
            box = document.createElement('p');
            box.id = 'jsProblem';
            box.className = 'error';
            box.setAttribute('role', 'alert');
            document.body.insertBefore(box, document.body.firstChild);
        }
        box.textContent = message;
    } catch (ignored) { /* nothing more we can do */ }
}

// Run one feature inside try/catch: if it breaks, log it and the other features keep working.
function safeRun(name, feature) {
    try {
        feature();
    } catch (err) {
        console.error('SweetTreats: "' + name + '" failed.', err);
        reportProblem('Something went wrong in "' + name + '". Please refresh the page.');
    } finally {
        // finally always runs, whether or not there was an error
        if (window.SWEET_DEBUG) console.log('SweetTreats: finished "' + name + '"');
    }
}

// Safety nets for errors nobody caught.
window.addEventListener('error', function (event) {
    console.error('Uncaught error:', event.message);
});
window.addEventListener('unhandledrejection', function (event) {
    console.error('Unhandled promise rejection:', event.reason);
    event.preventDefault();
});

// Find an element or throw a clear error if the page does not have it.
function need(id, part) {
    var el = document.getElementById(id);
    if (!el) throw new SweetTreatsError('Missing element #' + id, part);
    return el;
}

document.addEventListener('DOMContentLoaded', function () {
    function showError(field, message) {
        clearError(field);
        var p = document.createElement('p');
        p.className = 'error js-error';
        p.setAttribute('role', 'alert');
        p.textContent = message;
        field.insertAdjacentElement('afterend', p);
        field.setAttribute('aria-invalid', 'true');
    }
    function clearError(field) {
        var next = field.nextElementSibling;
        if (next && next.classList.contains('js-error')) next.remove();
        field.removeAttribute('aria-invalid');
    }

    // Validate every form before it is submitted (required + Regular Expressions).
    function checkField(field) {
        var value = field.value.trim();
        if (field.required && value === '') return 'This field is required.';
        if (value === '') return '';
        var rule = FIELD_RULES[field.id];
        if (rule && !PATTERNS[rule].test(value)) return MESSAGES[rule];
        if (field.maxLength > 0 && value.length > field.maxLength) return 'Maximum ' + field.maxLength + ' characters.';
        return '';
    }
    safeRun('form validation', function () {
        document.querySelectorAll('form.form').forEach(function (form) {
            form.setAttribute('novalidate', 'novalidate');
            form.addEventListener('submit', function (event) {
                var firstBad = null;
                try {
                    form.querySelectorAll('input, select, textarea').forEach(function (field) {
                        if (field.type === 'hidden') return;
                        clearError(field);
                        var message = checkField(field);
                        if (message) {
                            showError(field, message);
                            if (!firstBad) firstBad = field;
                        }
                    });
                } catch (err) {
                    // If the check itself breaks, do not block the user: PHP still validates on the server.
                    console.error('Validation error:', err);
                    return;
                }
                if (firstBad) {
                    event.preventDefault();
                    firstBad.focus();
                }
            });
            form.addEventListener('input', function (event) { clearError(event.target); });
            // Check a field again when the user leaves it (onblur).
            form.addEventListener('focusout', function (event) {
                var field = event.target;
                if (!field.matches || !field.matches('input, textarea') || field.type === 'hidden') return;
                clearError(field);
                var message = checkField(field);
                if (message) showError(field, message);
            });
        });
    });

    // Live character counter on long text areas.
    safeRun('character counter', function () {
        document.querySelectorAll('textarea[maxlength]').forEach(function (area) {
            var counter = document.createElement('small');
            counter.className = 'counter';
            area.insertAdjacentElement('afterend', counter);
            function update() { counter.textContent = area.value.length + ' / ' + area.maxLength; }
            area.addEventListener('input', update);
            update();
        });
    });

    // Auto-hide the success/notice message after a few seconds.
    safeRun('notice auto-hide', function () {
        var notice = document.querySelector('.notice');
        if (notice) setTimeout(function () { notice.style.display = 'none'; }, 5000);
    });

    // Confirm before deleting a recipe.
    safeRun('delete confirmation', function () {
        document.querySelectorAll('form[action="delete_recipe.php"]').forEach(function (form) {
            form.removeAttribute('onsubmit');
            form.addEventListener('submit', function (event) {
                if (!window.confirm('Delete this recipe? This cannot be undone.')) event.preventDefault();
            });
        });
    });

    // Highlight the current page in the navigation.
    safeRun('navigation highlight', function () {
        var page = location.pathname.split('/').pop() || 'index.php';
        document.querySelectorAll('.nav-links a').forEach(function (link) {
            if (link.getAttribute('href') === page) link.setAttribute('aria-current', 'page');
        });
    });

    // ---------- Features ported from Assignment 2 (same events, server-backed site) ----------
    safeRun('recipe modal', function () {

        // Recipe quick-view modal on the recipes page (onclick) + Escape to close (onkeydown).
        var modal = document.getElementById('modal');
        if (modal) {
            var openModal = function (title, text) {
                need('modalTitle', 'modal').textContent = title;
                need('modalBody', 'modal').textContent = text;
                modal.hidden = false;
            };
            var closeModal = function () { modal.hidden = true; };
            document.querySelectorAll('.view-recipe').forEach(function (link) {
                link.addEventListener('click', function (event) {
                    event.preventDefault();
                    openModal(link.getAttribute('data-name'), link.getAttribute('data-ingredients'));
                });
            });
            document.getElementById('modalClose').addEventListener('click', closeModal);
            modal.addEventListener('click', function (event) {
                if (event.target === modal) closeModal(); // click on the dark background
            });
            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape' && !modal.hidden) closeModal();
            });
        }
    });

    // Live recipe filtering on the recipes page (onkeyup), with a "no results" line.
    safeRun('recipe filter', function () {
        var filterInput = document.getElementById('recipeFilter');
        if (filterInput) {
            var noResults = document.getElementById('noResults');
            var filterRecipes = function () {
                var term = filterInput.value.trim().toLowerCase();
                var visible = 0;
                document.querySelectorAll('#recipeGrid .card').forEach(function (card) {
                    var title = card.querySelector('h3').textContent.toLowerCase();
                    var match = title.indexOf(term) !== -1;
                    card.style.display = match ? '' : 'none';
                    if (match) visible++;
                });
                noResults.hidden = visible !== 0;
            };
            filterInput.addEventListener('keyup', filterRecipes);
            filterInput.addEventListener('keydown', function (event) {
                if (event.key === 'Escape') { filterInput.value = ''; filterRecipes(); }
            });
        }
    });

    // Time-of-day greeting on the home page (runs when the page loads: onload).
    safeRun('greeting', function () {
        var greeting = document.getElementById('greeting');
        if (greeting) {
            var hour = new Date().getHours();
            var part = 'evening';
            if (hour < 12) part = 'morning';
            else if (hour < 18) part = 'afternoon';
            greeting.textContent = 'Good ' + part + ', welcome to SweetTreats';
        }
    });

    // Card highlight on mouseover/mouseout.
    safeRun('card highlight', function () {
        document.querySelectorAll('.card').forEach(function (card) {
            card.addEventListener('mouseover', function () { card.classList.add('highlight'); });
            card.addEventListener('mouseout', function () { card.classList.remove('highlight'); });
        });
    });

    // Button pressed effect (mousedown/mouseup).
    safeRun('button effect', function () {
        document.querySelectorAll('button').forEach(function (btn) {
            btn.addEventListener('mousedown', function () { btn.classList.add('pressed'); });
            btn.addEventListener('mouseup', function () { btn.classList.remove('pressed'); });
            btn.addEventListener('mouseout', function () { btn.classList.remove('pressed'); });
        });
    });

    // Back-to-top button appears after scrolling.
    safeRun('back to top', function () {
        var backTop = document.getElementById('backTopBtn');
        if (backTop) {
            window.addEventListener('scroll', function () { backTop.hidden = window.scrollY < 400; });
            backTop.addEventListener('click', function () { window.scrollTo({ top: 0, behavior: 'smooth' }); });
        }
    });

    // Password length counter on the login form (onkeyup).
    safeRun('password counter', function () {
        var loginPassword = document.getElementById('password');
        var passwordHint = document.getElementById('passwordHint');
        if (loginPassword && passwordHint) {
            var MIN_PASSWORD = 6;
            loginPassword.addEventListener('keyup', function () {
                var len = loginPassword.value.length;
                passwordHint.textContent = 'Password length: ' + len + ' / ' + MIN_PASSWORD + ' minimum';
                passwordHint.classList.toggle('ok', len >= MIN_PASSWORD);
            });
        }
    });
});
