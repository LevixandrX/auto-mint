// Анимация для сообщений, появляющихся динамически
document.addEventListener('DOMContentLoaded', function() {
    const observer = new MutationObserver(function(mutations) {
        mutations.forEach(function(mutation) {
            mutation.addedNodes.forEach(function(node) {
                if (node.nodeType === 1) {
                    // Анимация для alert
                    if (node.classList && node.classList.contains('alert')) {
                        node.style.animation = 'none';
                        setTimeout(function() {
                            node.style.animation = 'slideDownFadeIn 0.4s ease-out';
                        }, 10);
                    }
                    // Анимация для ошибок валидации
                    if (node.classList && (node.classList.contains('invalid-feedback') || node.classList.contains('help-block'))) {
                        node.style.animation = 'none';
                        setTimeout(function() {
                            node.style.animation = 'fadeInShake 0.4s ease-out';
                        }, 10);
                    }
                    // Анимация для полей с ошибками
                    if (node.classList && (node.classList.contains('is-invalid'))) {
                        node.style.animation = 'none';
                        setTimeout(function() {
                            node.style.animation = 'errorPulse 0.3s ease-out';
                        }, 10);
                    }
                }
            });
        });
    });
    
    observer.observe(document.body, {
        childList: true,
        subtree: true
    });
});
