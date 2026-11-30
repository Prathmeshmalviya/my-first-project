import { Editor } from '@tiptap/core';
import StarterKit from '@tiptap/starter-kit';
import Image from '@tiptap/extension-image';
import { Table } from '@tiptap/extension-table';
import { TableCell } from '@tiptap/extension-table/cell';
import { TableHeader } from '@tiptap/extension-table/header';
import { TableRow } from '@tiptap/extension-table/row';

const safeUrl = (value, media = false) => {
    const url = value.trim();

    if (!url || /[\u0000-\u001f\\]/.test(url) || url.startsWith('//')) {
        return false;
    }

    if (url.startsWith('/') || url.startsWith('#')) {
        return true;
    }

    try {
        const allowedProtocols = media ? ['http:', 'https:'] : ['http:', 'https:', 'mailto:'];
        return allowedProtocols.includes(new URL(url).protocol);
    } catch {
        return false;
    }
};

const mountEditor = (field) => {
    const form = field.closest('form');
    const toolbar = document.createElement('div');
    const surface = document.createElement('div');
    toolbar.className = 'tiptap-toolbar';
    toolbar.setAttribute('role', 'toolbar');
    toolbar.setAttribute('aria-label', 'Rich text formatting');
    surface.className = 'tiptap-surface';
    field.before(toolbar, surface);

    const editor = new Editor({
        element: surface,
        content: field.value,
        extensions: [
            StarterKit.configure({ heading: { levels: [2, 3, 4, 5, 6] } }),
            Table.configure({ resizable: false }),
            TableRow,
            TableHeader,
            TableCell,
            Image.configure({ inline: false, allowBase64: false }),
        ],
        editorProps: {
            attributes: { 'aria-label': 'Rich text content', class: 'tiptap-content' },
            transformPastedHTML: (html) => html,
        },
        onUpdate: ({ editor: currentEditor }) => {
            field.value = currentEditor.getHTML();
        },
    });

    const addButton = (label, command, pressed) => {
        const button = document.createElement('button');
        button.type = 'button';
        button.textContent = label;
        button.setAttribute('aria-label', label);
        button.addEventListener('mousedown', (event) => event.preventDefault());
        button.addEventListener('click', () => command(editor));
        if (pressed) {
            editor.on('selectionUpdate', () => button.setAttribute('aria-pressed', String(pressed(editor))));
            editor.on('transaction', () => button.setAttribute('aria-pressed', String(pressed(editor))));
            button.setAttribute('aria-pressed', String(pressed(editor)));
        }
        toolbar.append(button);
    };

    addButton('Paragraph', (instance) => instance.chain().focus().setParagraph().run());
    [2, 3, 4, 5, 6].forEach((level) => addButton(`H${level}`, (instance) => instance.chain().focus().toggleHeading({ level }).run()));
    addButton('Bold', (instance) => instance.chain().focus().toggleBold().run(), (instance) => instance.isActive('bold'));
    addButton('Italic', (instance) => instance.chain().focus().toggleItalic().run(), (instance) => instance.isActive('italic'));
    addButton('Underline', (instance) => instance.chain().focus().toggleUnderline().run(), (instance) => instance.isActive('underline'));
    addButton('Bulleted list', (instance) => instance.chain().focus().toggleBulletList().run());
    addButton('Numbered list', (instance) => instance.chain().focus().toggleOrderedList().run());
    addButton('Blockquote', (instance) => instance.chain().focus().toggleBlockquote().run());
    addButton('Horizontal rule', (instance) => instance.chain().focus().setHorizontalRule().run());
    addButton('Insert table', (instance) => instance.chain().focus().insertTable({ rows: 3, cols: 3, withHeaderRow: true }).run());
    addButton('Add table row', (instance) => instance.chain().focus().addRowAfter().run());
    addButton('Add table column', (instance) => instance.chain().focus().addColumnAfter().run());
    addButton('Delete table row', (instance) => instance.chain().focus().deleteRow().run());
    addButton('Delete table column', (instance) => instance.chain().focus().deleteColumn().run());
    addButton('Delete table', (instance) => instance.chain().focus().deleteTable().run());
    addButton('Link', (instance) => {
        const href = window.prompt('Enter a URL (https, http, mailto, /path, or #anchor)');
        if (href && safeUrl(href)) {
            instance.chain().focus().setLink({ href }).run();
        }
    });
    addButton('Remove link', (instance) => instance.chain().focus().unsetLink().run());
    addButton('Image URL', (instance) => {
        const src = window.prompt('Enter an https/http URL or site-relative image path. Recommended content image: 1200 × 800 px.');
        if (!src || !safeUrl(src, true)) {
            return;
        }
        const alt = window.prompt('Describe the image for users who cannot see it.')?.trim();
        if (alt) {
            instance.chain().focus().setImage({ src: src.trim(), alt }).run();
        }
    });
    addButton('Undo', (instance) => instance.chain().focus().undo().run());
    addButton('Redo', (instance) => instance.chain().focus().redo().run());

    field.hidden = true;
    form?.addEventListener('submit', () => {
        field.value = editor.getHTML();
    });
};

document.querySelectorAll('[data-rich-text-editor]').forEach(mountEditor);

const editForm = document.querySelector('#homepage-section-edit');
const previewForm = document.querySelector('#homepage-section-preview');
const previewButton = document.querySelector('[data-preview-draft]');

previewButton?.addEventListener('click', () => {
    if (!editForm || !previewForm) {
        return;
    }

    previewForm.querySelectorAll('input[data-draft-field]').forEach((input) => input.remove());
    ['eyebrow', 'heading', 'heading_level', 'button_label', 'button_url', 'secondary_button_label', 'secondary_button_url', 'body'].forEach((name) => {
        const field = editForm.elements.namedItem(name);
        if (!field) {
            return;
        }
        const hidden = document.createElement('input');
        hidden.type = 'hidden';
        hidden.name = name;
        hidden.value = field.value;
        hidden.dataset.draftField = 'true';
        previewForm.append(hidden);
    });
    const visibility = document.createElement('input');
    visibility.type = 'hidden';
    visibility.name = 'is_visible';
    visibility.value = editForm.elements.namedItem('is_visible')?.checked ? '1' : '0';
    visibility.dataset.draftField = 'true';
    previewForm.append(visibility);
    previewForm.requestSubmit();
});
