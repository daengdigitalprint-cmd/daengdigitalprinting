<template>
  <div class="ckeditor-wrapper">
    <div 
      ref="editorElement"
      class="ckeditor-content"
      :style="{ minHeight: height }"
    ></div>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted, watch, onUnmounted } from 'vue';
import ClassicEditor from '@ckeditor/ckeditor5-build-classic';

interface Props {
  modelValue: string;
  placeholder?: string;
  height?: string;
}

interface Emits {
  (e: 'update:modelValue', value: string): void;
  (e: 'ready', editor: any): void;
  (e: 'focus', event: any, editor: any): void;
  (e: 'blur', event: any, editor: any): void;
}

const props = withDefaults(defineProps<Props>(), {
  placeholder: 'Tulis konten artikel...',
  height: '400px'
});

const emit = defineEmits<Emits>();

const editorElement = ref<HTMLElement>();
let editor: any = null;

const editorConfig = {
  placeholder: props.placeholder,
  toolbar: [
    'heading',
    '|',
    'bold',
    'italic',
    'underline',
    'strikethrough',
    '|',
    'numberedList',
    'bulletedList',
    '|',
    'outdent',
    'indent',
    '|',
    'link',
    'blockQuote',
    'insertTable',
    '|',
    'undo',
    'redo'
  ],
  table: {
    contentToolbar: [
      'tableColumn',
      'tableRow',
      'mergeTableCells'
    ]
  },
  removePlugins: ['CKFinderUploadAdapter', 'CKFinder', 'EasyImage', 'Image', 'ImageCaption', 'ImageStyle', 'ImageToolbar', 'ImageUpload'],
  removeButtons: ['Image']
};

const onReady = (editor: any) => {
  emit('ready', editor);
};

const onFocus = (event: any, editor: any) => {
  emit('focus', event, editor);
};

const onBlur = (event: any, editor: any) => {
  emit('blur', event, editor);
};

onMounted(async () => {
  if (editorElement.value) {
    try {
      editor = await ClassicEditor.create(editorElement.value, editorConfig);
      
      // Set initial content
      editor.setData(props.modelValue);
      
      // Listen for changes
      editor.model.document.on('change:data', () => {
        const data = editor.getData();
        emit('update:modelValue', data);
      });
      
      // Set up event listeners
      editor.editing.view.document.on('focus', (event: any) => onFocus(event, editor));
      editor.editing.view.document.on('blur', (event: any) => onBlur(event, editor));
      
      onReady(editor);
    } catch (error) {
      console.error('Failed to create CKEditor:', error);
    }
  }
});

// Watch for external changes
watch(() => props.modelValue, (newValue) => {
  if (editor && newValue !== editor.getData()) {
    editor.setData(newValue);
  }
});

// Cleanup
onUnmounted(() => {
  if (editor) {
    editor.destroy();
  }
});
</script>

<style scoped>
.ckeditor-wrapper {
  @apply w-full;
}

.ckeditor-content {
  border: 1px solid #d1d5db;
  border-radius: 0.5rem;
  min-height: 400px;
  max-height: 600px;
  overflow-y: auto;
}

.ckeditor-content:focus-within {
  border-color: #10b981;
  box-shadow: 0 0 0 2px rgba(16, 185, 129, 0.2);
}

/* Error state */
.error .ckeditor-content {
  border-color: #ef4444;
}

/* CKEditor specific styles */
:deep(.ck-editor__editable) {
  min-height: 400px;
  max-height: 600px;
  overflow-y: auto;
}

:deep(.ck-editor__editable_inline) {
  border: 1px solid #d1d5db;
  border-radius: 0.5rem;
  padding: 1rem;
}

:deep(.ck-editor__editable:focus) {
  border-color: #10b981;
  box-shadow: 0 0 0 2px rgba(16, 185, 129, 0.2);
}

:deep(.ck-toolbar) {
  border: 1px solid #d1d5db;
  border-bottom: none;
  border-radius: 0.5rem 0.5rem 0 0;
  background: #f9fafb;
}

:deep(.ck-editor__editable_inline) {
  border-radius: 0 0 0.5rem 0.5rem;
}

/* Error state */
.error :deep(.ck-editor__editable_inline) {
  border-color: #ef4444;
}

.error :deep(.ck-toolbar) {
  border-color: #ef4444;
}

/* Heading styles in editor */
:deep(.ck-content h1) {
  font-size: 2rem;
  font-weight: 700;
  color: #111827;
  margin: 2rem 0 1rem 0;
  line-height: 1.2;
}

:deep(.ck-content h2) {
  font-size: 1.5rem;
  font-weight: 600;
  color: #1f2937;
  margin: 1.5rem 0 1rem 0;
  line-height: 1.3;
}

:deep(.ck-content h3) {
  font-size: 1.25rem;
  font-weight: 600;
  color: #374151;
  margin: 1.25rem 0 0.75rem 0;
  line-height: 1.4;
}

:deep(.ck-content h4) {
  font-size: 1.125rem;
  font-weight: 600;
  color: #4b5563;
  margin: 1rem 0 0.5rem 0;
  line-height: 1.4;
}

:deep(.ck-content h5) {
  font-size: 1rem;
  font-weight: 600;
  color: #6b7280;
  margin: 0.75rem 0 0.5rem 0;
  line-height: 1.4;
}

:deep(.ck-content h6) {
  font-size: 0.875rem;
  font-weight: 600;
  color: #9ca3af;
  margin: 0.5rem 0 0.25rem 0;
  line-height: 1.4;
}

:deep(.ck-content p) {
  margin: 0.75rem 0;
  line-height: 1.6;
  color: #374151;
}

:deep(.ck-content ul), :deep(.ck-content ol) {
  margin: 0.75rem 0;
  padding-left: 1.5rem;
}

:deep(.ck-content li) {
  margin: 0.25rem 0;
  line-height: 1.5;
}

:deep(.ck-content blockquote) {
  border-left: 4px solid #e5e7eb;
  padding-left: 1rem;
  margin: 1rem 0;
  font-style: italic;
  color: #6b7280;
}

:deep(.ck-content table) {
  border-collapse: collapse;
  width: 100%;
  margin: 1rem 0;
}

:deep(.ck-content th), :deep(.ck-content td) {
  border: 1px solid #d1d5db;
  padding: 0.5rem;
  text-align: left;
}

:deep(.ck-content th) {
  background-color: #f9fafb;
  font-weight: 600;
}
</style>
