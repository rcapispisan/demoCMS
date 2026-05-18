<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/suneditor@2.47.0/dist/css/suneditor.min.css">
<script src="https://cdn.jsdelivr.net/npm/suneditor@2.47.0/dist/suneditor.min.js"
    onload="window.__sunEditorCdnReady = true; if (typeof window.flushAdminWysiwygPending === 'function') window.flushAdminWysiwygPending();"
    onerror="window.__sunEditorCdnFailed = true;"></script>
<style>
    .sun-editor {
        border-radius: 6px;
        border-color: #ddd;
        font-family: inherit;
    }
    .sun-editor .se-toolbar {
        border-radius: 6px 6px 0 0;
        background: #f8fafc;
    }
    textarea.wysiwyg-html-block[data-wysiwyg-ready] {
        display: none;
    }
    .wysiwyg-html-block-wrap .wysiwyg-load-hint {
        font-size: 12px;
        color: #666;
        margin: 0 0 6px;
    }
    .wysiwyg-html-block-wrap.wysiwyg-failed .wysiwyg-load-hint {
        color: #b45309;
    }
</style>
<script>
    (function () {
        window.__adminWysiwygEditors = window.__adminWysiwygEditors || new Map();
        window.__adminWysiwygPending = window.__adminWysiwygPending || new Set();

        function wrapTextarea(ta) {
            if (ta.closest('.wysiwyg-html-block-wrap')) {
                return ta.closest('.wysiwyg-html-block-wrap');
            }
            const wrap = document.createElement('div');
            wrap.className = 'wysiwyg-html-block-wrap';
            const hint = document.createElement('p');
            hint.className = 'wysiwyg-load-hint';
            hint.textContent = 'Loading visual editor…';
            ta.parentNode.insertBefore(wrap, ta);
            wrap.appendChild(hint);
            wrap.appendChild(ta);
            return wrap;
        }

        function createEditorFor(ta) {
            if (!ta || ta.getAttribute('data-wysiwyg-ready') === '1') {
                return true;
            }

            const wrap = wrapTextarea(ta);
            const hint = wrap.querySelector('.wysiwyg-load-hint');

            if (window.__sunEditorCdnFailed || typeof SUNEDITOR === 'undefined') {
                if (hint) {
                    hint.textContent = 'Visual editor could not load (network). Use “Insert image from uploads” below, or edit HTML in the box.';
                }
                wrap.classList.add('wysiwyg-failed');
                return false;
            }

            try {
                const editor = SUNEDITOR.create(ta, {
                    height: '260px',
                    minHeight: '160px',
                    width: '100%',
                    display: 'block',
                    buttonList: [
                        ['undo', 'redo'],
                        ['bold', 'italic', 'underline', 'strike'],
                        ['removeFormat'],
                        ['fontColor', 'hiliteColor'],
                        ['align'],
                        ['list'],
                        ['horizontalRule', 'link'],
                        ['codeView'],
                    ],
                });

                ta.setAttribute('data-wysiwyg-ready', '1');
                window.__adminWysiwygEditors.set(ta, editor);
                if (hint) {
                    hint.remove();
                }
                return true;
            } catch (e) {
                console.warn('SunEditor init failed', e);
                if (hint) {
                    hint.textContent = 'Visual editor failed to start. Use “Insert image from uploads” below.';
                }
                wrap.classList.add('wysiwyg-failed');
                return false;
            }
        }

        window.flushAdminWysiwygPending = function () {
            const pending = Array.from(window.__adminWysiwygPending);
            window.__adminWysiwygPending.clear();
            pending.forEach(createEditorFor);
        };

        window.initAdminWysiwyg = function (root) {
            root = root || document;
            root.querySelectorAll('textarea.wysiwyg-html-block:not([data-wysiwyg-ready])').forEach(function (ta) {
                if (typeof SUNEDITOR === 'undefined' && !window.__sunEditorCdnFailed) {
                    window.__adminWysiwygPending.add(ta);
                    wrapTextarea(ta);
                    return;
                }
                createEditorFor(ta);
            });

            if (window.__adminWysiwygPending.size && typeof SUNEDITOR !== 'undefined') {
                window.flushAdminWysiwygPending();
            }
        };

        window.syncAdminWysiwyg = function () {
            window.__adminWysiwygEditors.forEach(function (editor, ta) {
                ta.value = editor.getContents();
            });
        };

        window.insertAdminWysiwygImage = function (ta, url) {
            const safeUrl = (url || '').replace(/"/g, '&quot;');
            const html = '<img src="' + safeUrl + '" alt="" style="max-width:100%;height:auto;">';
            const editor = window.__adminWysiwygEditors.get(ta);

            if (editor) {
                try {
                    if (typeof editor.insertHTML === 'function') {
                        editor.insertHTML(html, true);
                        return true;
                    }
                    if (editor.core && typeof editor.core.insertHTML === 'function') {
                        editor.core.insertHTML(html, true);
                        return true;
                    }
                } catch (e) {
                    console.warn('SunEditor insertHTML failed', e);
                }
            }

            ta.value = (ta.value || '') + html;
            if (editor && typeof editor.setContents === 'function') {
                editor.setContents(ta.value);
            }
            return true;
        };
    })();
</script>
