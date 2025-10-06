document.addEventListener('click', async (e) => {
	const badge = e.target.closest('.toggle-status-badge');
	if (!badge) return;
	e.preventDefault();
	const id = badge.getAttribute('data-id');
	try {
		const formData = new FormData();
		formData.append('action', 'toggle_status');
		formData.append('id', id);
		const res = await fetch('edit_task.php', {
			method: 'POST',
			body: formData
		});
		const data = await res.json();
		if (data.ok) {
			badge.setAttribute('data-status', data.status);
			badge.textContent = data.status;
			badge.classList.toggle('badge-success', data.status === 'Completed');
			badge.classList.toggle('badge-pending', data.status !== 'Completed');
		} else {
			alert('Failed to toggle status');
		}
	} catch (err) {
		alert('Network error');
	}
});


