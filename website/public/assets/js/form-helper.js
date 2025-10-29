function handleFormSubmitLoading(formSelector, timeout = 8000) {
    const form = $(formSelector);

    form.on('submit', function() {
        const submitBtn = $(this).find('button[type="submit"]');
        const originalText = submitBtn.html();

        submitBtn.prop('disabled', true).html(`
            <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
            Menyimpan...
        `);

        // fallback restore tombol jika form tidak redirect
        setTimeout(() => {
            submitBtn.prop('disabled', false).html(originalText);
        }, timeout);
    });
}
