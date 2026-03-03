document.addEventListener('DOMContentLoaded', function() {
    const requestBtns = document.querySelectorAll('.request-btn:not(.disabled)');
    
    requestBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const bookId = this.dataset.book;
            const originalText = this.textContent;
            
            this.disabled = true;
            this.textContent = 'Отправка...';
            
            fetch('request.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({book_id: bookId})
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showNotification('Заявка успешно отправлена администратору', 'success');
                    this.textContent = 'Заявка отправлена';
                    this.classList.add('disabled');
                } else {
                    showNotification('Ошибка: ' + (data.error || 'Неизвестная ошибка'), 'error');
                    this.disabled = false;
                    this.textContent = originalText;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification('Ошибка соединения с сервером', 'error');
                this.disabled = false;
                this.textContent = originalText;
            });
        });
    });

    function updateNotifications() {
        const notifSpan = document.getElementById('notifications');
        if (!notifSpan) return;
        
        fetch('get_notifications.php')
            .then(response => response.json())
            .then(data => {
                if (data.count > 0) {
                    notifSpan.textContent = data.count;
                    notifSpan.style.display = 'inline';
                    notifSpan.title = `У вас ${data.count} просроченн${data.count === 1 ? 'ая книга' : 'ые книги'}`;
                } else {
                    notifSpan.style.display = 'none';
                }
            })
            .catch(error => console.error('Error updating notifications:', error));
    }

    function showNotification(message, type) {
        const notification = document.createElement('div');
        notification.className = `notification ${type}`;
        notification.textContent = message;
        notification.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 15px 20px;
            background: ${type === 'success' ? '#2ecc71' : '#e74c3c'};
            color: white;
            border-radius: 5px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            z-index: 1000;
            animation: slideIn 0.3s ease;
        `;

        const style = document.createElement('style');
        style.textContent = `
            @keyframes slideIn {
                from {
                    transform: translateX(100%);
                    opacity: 0;
                }
                to {
                    transform: translateX(0);
                    opacity: 1;
                }
            }
        `;
        document.head.appendChild(style);

        document.body.appendChild(notification);

        setTimeout(() => {
            notification.style.animation = 'slideIn 0.3s ease reverse';
            setTimeout(() => {
                document.body.removeChild(notification);
            }, 300);
        }, 3000);
    }

    if (document.getElementById('notifications')) {
        updateNotifications();
        setInterval(updateNotifications, 60000);
    }

    const confirmButtons = document.querySelectorAll('[data-confirm]');
    confirmButtons.forEach(btn => {
        btn.addEventListener('click', function(e) {
            if (!confirm(this.dataset.confirm)) {
                e.preventDefault();
            }
        });
    });

    const messages = document.querySelectorAll('.error-message, .success-message, .info-message');
    messages.forEach(msg => {
        setTimeout(() => {
            msg.style.transition = 'opacity 0.5s';
            msg.style.opacity = '0';
            setTimeout(() => {
                if (msg.parentNode) {
                    msg.parentNode.removeChild(msg);
                }
            }, 500);
        }, 5000);
    });
});