<script>
    document.addEventListener('click', async (event) => {
        const button = event.target.closest('[data-translate]');
        if (!button) {
            return;
        }
        event.preventDefault();
        const source = document.getElementById(button.dataset.from);
        const target = document.getElementById(button.dataset.to);
        if (!source || !target || source.value.trim() === '') {
            return;
        }
        const label = button.textContent;
        button.disabled = true;
        button.textContent = 'Menerjemahkan...';
        try {
            const response = await fetch(@json(route('admin.translate')), {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': @json(csrf_token()),
                },
                body: JSON.stringify({ text: source.value, source: 'id', target: 'ja' }),
            });
            const data = await response.json();
            if (!response.ok) {
                throw new Error(data.message || 'Terjemahan gagal.');
            }
            target.value = data.translation;
        } catch (error) {
            alert(error.message);
        } finally {
            button.disabled = false;
            button.textContent = label;
        }
    });
</script>
