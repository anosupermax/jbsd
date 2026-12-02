document.querySelectorAll('[data-upload-form]').forEach((form) => {
    const input = form.querySelector('[data-upload-input]');
    if (!input) return;

    const dropzone = form.querySelector('[data-dropzone]');
    const list = form.querySelector('[data-upload-list]');
    const feedback = form.querySelector('[data-upload-feedback]');
    const submit = form.querySelector('[data-upload-submit]');
    const submitLabel = form.querySelector('[data-upload-submit-label]');
    const token = form.querySelector('input[name="_token"]');
    const album = form.querySelector('select[name="album_id"]');
    const maxBytes = Number(form.dataset.uploadMaxBytes) || 48 * 1024 * 1024;
    const prefixes = (form.dataset.uploadPrefixes || '').split(',').filter(Boolean);
    const noun = form.dataset.uploadNoun || 'file';
    const baseLabel = form.dataset.uploadLabel || 'Upload media';

    let selected = [];
    let uploaded = new Set();
    let busy = false;
    let rows = [];

    const formatSize = (bytes) => {
        if (bytes >= 1048576) return `${(bytes / 1048576).toFixed(1)} MB`;
        if (bytes >= 1024) return `${Math.round(bytes / 1024)} KB`;
        return `${bytes} B`;
    };

    const syncInput = () => {
        if (typeof DataTransfer === 'undefined') return;

        const transfer = new DataTransfer();
        selected.forEach((file) => transfer.items.add(file));
        input.files = transfer.files;
    };

    const setFeedback = (message) => {
        feedback.textContent = message;
        feedback.classList.toggle('hidden', !message);
    };

    const render = () => {
        list.innerHTML = '';
        rows = [];

        if (!selected.length) {
            list.classList.add('hidden');
            submit.disabled = true;
            submitLabel.textContent = baseLabel;
            return;
        }

        list.classList.remove('hidden');
        submit.disabled = false;
        submitLabel.textContent = `Upload ${selected.length} ${selected.length === 1 ? noun : `${noun}s`}`;

        selected.forEach((file, index) => {
            const row = document.createElement('li');
            row.className = 'flex items-center gap-3 rounded-xl border border-slate-200 bg-slate-50/70 p-2.5';

            const thumb = document.createElement('span');
            thumb.className = 'flex h-10 w-12 shrink-0 items-center justify-center overflow-hidden rounded-lg bg-white text-[9px] font-bold uppercase tracking-[0.08em] text-slate-400';

            if (file.type.startsWith('image/')) {
                const image = document.createElement('img');
                image.className = 'h-full w-full object-cover';
                image.src = URL.createObjectURL(file);
                image.alt = '';
                image.addEventListener('load', () => URL.revokeObjectURL(image.src), { once: true });
                thumb.append(image);
            } else {
                thumb.textContent = file.name.split('.').pop() || 'video';
            }

            const meta = document.createElement('span');
            meta.className = 'min-w-0 flex-1';

            const name = document.createElement('span');
            name.className = 'block truncate text-xs font-semibold text-ink';
            name.textContent = file.name;

            const status = document.createElement('span');
            status.className = 'mt-0.5 block text-[10px] text-slate-400';
            status.textContent = `${formatSize(file.size)} · Ready`;

            meta.append(name, status);

            const remove = document.createElement('button');
            remove.type = 'button';
            remove.className = 'shrink-0 rounded-full border border-slate-200 px-2.5 py-1 text-[10px] font-semibold text-slate-400 transition hover:border-red-200 hover:text-red-500';
            remove.textContent = 'Remove';
            remove.addEventListener('click', () => {
                if (busy) return;

                selected.splice(index, 1);
                syncInput();
                render();
            });

            row.append(thumb, meta, remove);
            list.append(row);
            rows[index] = status;
        });
    };

    const addFiles = (files) => {
        setFeedback('');

        const incoming = [...files];
        const media = incoming.filter((file) => !file.type || prefixes.some((prefix) => file.type.startsWith(prefix)));
        const tooLarge = media.filter((file) => file.size > maxBytes);
        const valid = media.filter((file) => file.size <= maxBytes);

        if (incoming.length !== media.length) {
            setFeedback('That file type cannot be uploaded here.');
        }

        if (tooLarge.length) {
            setFeedback(`${tooLarge.length} ${tooLarge.length === 1 ? 'file was' : 'files were'} skipped because the limit is ${Math.round(maxBytes / 1048576)}MB per file.`);
        }

        if (valid.length) {
            selected = [...selected, ...valid];
            syncInput();
            render();
        }
    };

    const setStatus = (index, message, classes) => {
        const status = rows[index];
        if (!status) return;

        status.textContent = message;
        status.className = `mt-0.5 block text-[10px] ${classes}`;
    };

    const uploadOne = (file, index) => new Promise((resolve, reject) => {
        const xhr = new XMLHttpRequest();
        xhr.open('POST', form.action, true);
        xhr.setRequestHeader('Accept', 'application/json');
        xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');

        setStatus(index, 'Uploading…', 'text-ice');

        xhr.upload.addEventListener('progress', (event) => {
            if (!event.lengthComputable) return;

            const percent = Math.round((event.loaded / event.total) * 100);
            setStatus(index, `Uploading… ${percent}%`, 'text-ice');
        });

        xhr.addEventListener('load', () => {
            if (xhr.status >= 200 && xhr.status < 300) {
                setStatus(index, 'Uploaded', 'text-emerald-600');
                resolve();
                return;
            }

            let message = 'Upload failed. Please try again.';

            try {
                const payload = JSON.parse(xhr.responseText);
                const errors = payload.errors ? Object.values(payload.errors).flat() : [];
                message = errors[0] || payload.message || message;
            } catch (error) {
                // Keep the default message when the response is not JSON.
            }

            setStatus(index, message, 'text-red-600');
            reject(new Error(message));
        });

        xhr.addEventListener('error', () => {
            setStatus(index, 'Network error. Please try again.', 'text-red-600');
            reject(new Error('Network error.'));
        });

        const data = new FormData();
        data.append('file', file);

        if (token) data.append('_token', token.value);
        if (album && album.value) data.append('album_id', album.value);

        xhr.send(data);
    });

    input.addEventListener('change', () => {
        addFiles(input.files);
        input.value = '';
    });

    ['dragenter', 'dragover'].forEach((type) => {
        dropzone.addEventListener(type, (event) => {
            event.preventDefault();
            dropzone.classList.add('border-ice', 'bg-frost/70');
        });
    });

    ['dragleave', 'dragend', 'drop'].forEach((type) => {
        dropzone.addEventListener(type, (event) => {
            event.preventDefault();
            dropzone.classList.remove('border-ice', 'bg-frost/70');
        });
    });

    dropzone.addEventListener('drop', (event) => {
        addFiles(event.dataTransfer ? event.dataTransfer.files : []);
    });

    form.addEventListener('submit', async (event) => {
        if (busy) {
            event.preventDefault();
            return;
        }

        if (album && !album.value) {
            event.preventDefault();
            setFeedback('Choose a category before uploading.');
            album.focus();
            return;
        }

        if (!selected.length || typeof DataTransfer === 'undefined') {
            return;
        }

        event.preventDefault();
        busy = true;
        setFeedback('');
        submit.disabled = true;

        for (let index = 0; index < selected.length; index++) {
            if (uploaded.has(index)) continue;

            submitLabel.textContent = `Uploading ${index + 1} of ${selected.length}…`;

            try {
                await uploadOne(selected[index], index);
                uploaded.add(index);
            } catch (error) {
                setFeedback(error.message);
                submit.disabled = false;
                submitLabel.textContent = 'Retry remaining files';
                busy = false;
                return;
            }
        }

        submitLabel.textContent = 'Upload complete — refreshing…';
        window.location.reload();
    });
});
