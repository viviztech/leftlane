document.addEventListener('click', async (event) => {
    const link = event.target.closest('[data-share]');
    if (!link || !navigator.share) return;
    event.preventDefault();
    try {
        await navigator.share({title: link.dataset.title, url: link.dataset.url});
    } catch (error) {
        if (error.name !== 'AbortError') location.assign(link.href);
    }
});

const bodyEditor = document.querySelector('#article-body');
if (bodyEditor) {
    function insertMarkdown(text) {
        bodyEditor.setRangeText(text, bodyEditor.selectionStart, bodyEditor.selectionEnd, 'end');
        bodyEditor.form.elements.format.value = 'markdown';
        bodyEditor.focus();
    }
    document.querySelector('#format-tools').addEventListener('click', event => {
        const button = event.target.closest('[data-prefix]');
        if (!button) return;
        const selection = bodyEditor.value.slice(bodyEditor.selectionStart, bodyEditor.selectionEnd);
        insertMarkdown(button.dataset.prefix + selection + (button.dataset.suffix || ''));
    });
    document.querySelector('#insert-media').addEventListener('click', () => {
        const select = document.querySelector('#media-choice');
        const {url, alt, caption} = select.selectedOptions[0].dataset;
        if (!url) return;
        insertMarkdown('\n\n![' + alt.replaceAll(']', '') + '](' + url + ')\n\n' + (caption || '') + '\n\n');
        select.value = '';
    });
}
