const question = 'Ir nesaglabātas izmaiņas. Vai tiešām aizvērt šo lapu?';

const hasUnsavedChanges = () => window.Livewire.all().some((component) => component.$wire.$dirty());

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
