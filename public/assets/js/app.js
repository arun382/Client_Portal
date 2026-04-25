document.addEventListener('DOMContentLoaded', function () {
    M.AutoInit();

    document.querySelectorAll('[data-toast]').forEach(function (node) {
        M.toast({ html: node.getAttribute('data-toast'), classes: node.getAttribute('data-toast-class') || '' });
        node.remove();
    });
});

