<div class="modal-layer house-ask-layer" id="office-ask" hidden>
    <div class="modal house-ask" role="dialog" aria-labelledby="office-ask-copy">
        <h3>Confirm</h3>
        <p id="office-ask-copy">This action cannot be undone.</p>
        <div class="house-ask-acts">
            <button class="btn btn-danger" type="button" id="office-ask-yes">Delete</button>
            <button class="btn btn-ghost" type="button" id="office-ask-leave">Cancel</button>
        </div>
    </div>
</div>
<script>
(() => {
    const layer = document.getElementById('office-ask');
    const copy = document.getElementById('office-ask-copy');
    let pending = null;
    const close = () => {
        pending = null;
        layer.classList.remove('is-on');
        layer.hidden = true;
    };
    document.addEventListener('submit', (event) => {
        const form = event.target;
        if (!(form instanceof HTMLFormElement) || !form.dataset.ask || form.dataset.asked === '1') return;
        event.preventDefault();
        pending = form;
        copy.textContent = form.dataset.ask;
        layer.hidden = false;
        layer.classList.add('is-on');
    });
    document.getElementById('office-ask-yes').addEventListener('click', () => {
        if (!pending) return;
        pending.dataset.asked = '1';
        pending.submit();
    });
    document.getElementById('office-ask-leave').addEventListener('click', close);
    layer.addEventListener('click', (event) => {
        if (event.target === layer) close();
    });
})();
</script>
