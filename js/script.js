// Модальное окно
const modal = document.getElementById('orderModal');
const serviceInput = document.getElementById('modalServiceId');
const msgBox = document.getElementById('msg');

function openModal(id) {
    serviceInput.value = id;
    modal.style.display = "block";
    msgBox.innerText = "";
}

function closeModal() {
    modal.style.display = "none";
}

// Закрытие по клику вне окна
window.onclick = function(event) {
    if (event.target == modal) {
        closeModal();
    }
}

// Отправка формы (AJAX)
document.getElementById('orderForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);

    fetch('api.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            msgBox.style.color = 'green';
            msgBox.innerText = data.message;
            this.reset();
            setTimeout(closeModal, 2000);
        } else {
            msgBox.style.color = 'red';
            msgBox.innerText = data.message;
        }
    })
    .catch(error => console.error('Error:', error));
});