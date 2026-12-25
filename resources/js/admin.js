const question = 'Ir nesaglabātas izmaiņas. Vai tiešām aizvērt šo lapu?';

const hasUnsavedChanges = () => document.querySelector('ui-file-upload[data-loading]') || window.Livewire.all().some((component) => component.$wire.$dirty());

document.addEventListener('livewire:navigate', (event) => {
  if (hasUnsavedChanges() && !confirm(question)) {
    event.preventDefault();
  }
});

window.addEventListener('beforeunload', (event) => {
  if (hasUnsavedChanges()) {
    event.preventDefault();
  }
});

/**
 * Sends the chosen photos one after another. A bucket takes one file at a time, and every photo is saved as soon as it arrives.
 */
document.addEventListener('alpine:init', () => {
  window.Alpine.data('photoUploads', () => ({
    current: 0,
    total: 0,
    failed: [],

    init() {
      // Without this, a file that the server could not take would keep the next ones waiting.
      ['_startUpload', '_finishUpload'].forEach((action) => this.$wire.$intercept(action, ({ onError, onFailure }) => {
        const skip = () => this.$wire.$cancelUpload('uploads');
        onError(skip);
        onFailure(skip);
      }));
    },

    async send(dropzone) {
      const files = [...dropzone.files];
      const left = new Set(files);
      const tell = (event, detail = {}) => dropzone.dispatchEvent(new CustomEvent(`livewire-upload-${event}`, { bubbles: true, detail }));

      this.failed = [];
      this.total = files.length;
      tell('start');

      try {
        await this.$wire.startAdding();

        for (const [index, file] of files.entries()) {
          this.current = index + 1;

          if (await this.upload(file, (percent) => tell('progress', { progress: Math.round((index * 100 + percent) / files.length) }))) {
            left.delete(file);
          }
        }

        await this.$wire.finishAdding();
      } finally {
        this.failed = [...left].map((file) => file.name);
        this.total = 0;
        tell('finish');
      }
    },

    upload(file, onProgress) {
      return new Promise((resolve) => {
        const fail = () => resolve(false);
        this.$wire.$upload('uploads', file, () => resolve(true), fail, (event) => onProgress(event.detail.progress), fail);
      });
    },
  }));
});
