document.addEventListener('DOMContentLoaded', function() {
    const quill = new Quill('#quill-editor', {
        theme: 'snow',
        modules: {
            toolbar: [
                ['bold', 'italic', 'underline', 'strike'],
                ['blockquote', 'code-block'],
                [{ 'header': 1 }, { 'header': 2 }],
                [{ 'list': 'ordered' }, { 'list': 'bullet' }],
                [{ 'script': 'sub' }, { 'script': 'super' }],
                [{ 'indent': '-1' }, { 'indent': '+1' }],
                [{ 'direction': 'rtl' }],
                [{ 'size': ['small', false, 'large', 'huge'] }],
                [{ 'header': [1, 2, 3, 4, 5, 6, false] }],
                [{ 'color': [] }, { 'background': [] }],
                [{ 'font': [] }],
                [{ 'align': [] }],
                ['clean'],
                ['image']
            ]
        }
    });

    // Custom image upload handler
    function selectLocalImage() {
        const input = document.createElement('input');
        input.setAttribute('type', 'file');
        input.setAttribute('accept', 'image/*');
        input.click();

        input.onchange = () => {
            const file = input.files[0];
            if (/^image\//.test(file.type)) {
                saveToServer(file);
            } else {
                alert('Only images are supported.');
            }
        };
    }

    function saveToServer(file) {
        const formData = new FormData();
        formData.append('upload_image', file);
        formData.append('action', 'qfpp_upload_image');
        formData.append('_wpnonce', qfpp_ajax.nonce);

        fetch(qfpp_ajax.ajax_url, {
            method: 'POST',
            credentials: 'same-origin',
            body: formData
        })
        .then(response => response.json())
        .then(result => {
            if(result.success) {
                const range = quill.getSelection();
                quill.insertEmbed(range.index, 'image', result.data.url);
            } else {
                alert('Upload failed: ' + result.data.message);
            }
        })
        .catch(() => alert('Upload failed'));
    }

    quill.getModule('toolbar').addHandler('image', selectLocalImage);

    // On form submit, copy quill content to hidden input and send via ajax
    const form = document.getElementById('qfpp-post-form');
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        document.getElementById('qfpp-post-content').value = quill.root.innerHTML;

        const data = new FormData(form);
        data.append('action', 'qfpp_submit_post');

        fetch(qfpp_ajax.ajax_url, {
            method: 'POST',
            credentials: 'same-origin',
            body: data
        })
        .then(response => response.json())
        .then(result => {
            const msgElem = document.getElementById('qfpp-message');
            if(result.success) {
                msgElem.innerHTML = '<span style="color:green;">Post submitted successfully!</span>';
                form.reset();
                quill.setContents([{ insert: '\n' }]);
            } else {
                msgElem.innerHTML = '<span style="color:red;">Error: ' + result.data.message + '</span>';
            }
        })
        .catch(() => {
            document.getElementById('qfpp-message').innerHTML = '<span style="color:red;">Unexpected error.</span>';
        });
    });
});
