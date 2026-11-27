/**
 * Integrity Engine Scripts
 * Asynchronous event payload inspection and verification triggers.
 */

document.addEventListener('DOMContentLoaded', () => {
    // Event Payload Inspector
    document.addEventListener('click', (e) => {
        const inspectBtn = e.target.closest('[data-inspect-event]');
        if (!inspectBtn) return;

        const eventId = inspectBtn.getAttribute('data-inspect-event');
        const modal = document.getElementById('payload-inspector-modal');
        const codeBlock = document.getElementById('payload-code-block');
        const modalTitle = document.getElementById('inspector-modal-title');

        if (!modal || !codeBlock) return;

        codeBlock.textContent = 'Loading canonical payload from secure ledger...';
        openModal('payload-inspector-modal');

        fetch(`${window.location.origin}/audit/${eventId}`, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success && data.event) {
                const ev = data.event;
                if (modalTitle) {
                    modalTitle.textContent = `Event #${ev.sequence_number} [${ev.event_type}] Payload`;
                }
                const formatted = typeof ev.payload_data === 'object'
                    ? JSON.stringify(ev.payload_data, null, 2)
                    : ev.event_payload;
                codeBlock.textContent = formatted;
            } else {
                codeBlock.textContent = 'Error: Failed to retrieve event payload.';
            }
        })
        .catch(() => {
            codeBlock.textContent = 'Network error: could not fetch event payload.';
        });
    });
});
