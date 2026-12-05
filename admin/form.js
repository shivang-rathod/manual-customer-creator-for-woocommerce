/* global srmccForm */
(function () {
    'use strict';
    const field = name => document.getElementById('srmcc-' + name);
    const first = field('first_name'), last = field('last_name');
    const user = field('username'), email = field('email');
    const autoUser = field('auto-username'), autoEmail = field('auto-email');
    if (!first || !last || !user || !email || !autoUser || !autoEmail) return;
    let manualUser = !!user.value, manualEmail = !!email.value;
    const stem = value => value.normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase().replace(/[^a-z0-9]/g, '').slice(0, 40);
    function update() {
        const name = stem(first.value + last.value);
        if (!manualUser) user.value = name || (first.value.trim() ? 'customer' : '');
        if (!manualEmail) email.value = user.value ? (stem(user.value) || 'customer') + '-offline@' + srmccForm.domain : '';
        autoUser.value = manualUser ? '0' : '1';
        autoEmail.value = manualEmail ? '0' : '1';
    }
    first.addEventListener('input', update);
    last.addEventListener('input', update);
    user.addEventListener('input', function () { manualUser = !!user.value; update(); });
    email.addEventListener('input', function () { manualEmail = !!email.value; update(); });
    update();
}());
