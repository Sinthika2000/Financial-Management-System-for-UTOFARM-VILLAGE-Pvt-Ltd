document.addEventListener('DOMContentLoaded', () => {
    document.getElementById('income-form').addEventListener('submit', handleFormSubmit);
});

function filterByDate() {
    const filterDate = document.getElementById('filter-date').value;
    const rows = document.querySelectorAll('#income-table tr[data-id]');
    rows.forEach(row => {
        const date = row.children[0].textContent;
        if (date === filterDate || filterDate === '') {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
}

function editIncome(button) {
    const row = button.closest('tr');
    const id = row.getAttribute('data-id');
    const date = row.children[0].textContent;
    const type = row.children[1].textContent;
    const amount = row.children[2].textContent;
    const description = row.children[3].textContent;

    document.getElementById('income-id').value = id;
    document.getElementById('income-date').value = date;
    document.getElementById('income-type').value = type;
    document.getElementById('income-amount').value = amount;
    document.getElementById('income-description').value = description;

    document.querySelector('#income-form button').textContent = 'Update Income';
}

function deleteIncome(button) {
    const row = button.closest('tr');
    const id = row.getAttribute('data-id');

    const formData = new FormData();
    formData.append('action', 'delete');
    formData.append('id', id);

    fetch('employee.php', {
        method: 'POST',
        body: formData,
    }).then(response => response.text())
      .then(data => {
          row.remove();
      });
}

function handleFormSubmit(event) {
    event.preventDefault();

    const form = event.target;
    const action = form.querySelector('button').textContent === 'Add Income' ? 'add' : 'update';

    const formData = new FormData(form);
    formData.set('action', action);

    fetch('employee.php', {
        method: 'POST',
        body: formData,
    }).then(response => response.text())
      .then(data => {
          window.location.reload();
      });
}
