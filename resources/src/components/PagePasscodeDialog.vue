<template>
  <a-modal
    :open="passcodeState.open"
    :title="passcodeState.title ? `${passcodeState.title} — Password required` : 'Password required'"
    :mask-closable="false"
    :keyboard="true"
    :width="380"
    destroy-on-close
    @cancel="cancel"
  >
    <p style="margin-bottom: 12px">Enter the password to open this page.</p>
    <a-input-password
      ref="inputRef"
      v-model:value="code"
      placeholder="Password"
      autocomplete="off"
      :status="error ? 'error' : ''"
      @press-enter="submit"
      @update:value="error = ''"
    />
    <div v-if="error" style="color: #ff4d4f; margin-top: 6px">{{ error }}</div>
    <template #footer>
      <a-button @click="cancel">Cancel</a-button>
      <a-button type="primary" @click="submit">Unlock</a-button>
    </template>
  </a-modal>
</template>

<script setup>
import { ref, watch, nextTick } from 'vue';
import { passcodeState, checkPagePasscode, closePagePasscode } from '../lib/pagePasscode';

const code = ref('');
const error = ref('');
const inputRef = ref(null);

watch(() => passcodeState.open, async open => {
  if (!open) return;
  code.value = '';
  error.value = '';
  await nextTick();
  setTimeout(() => inputRef.value?.focus?.(), 50);
}, { immediate: true });

function submit() {
  if (checkPagePasscode(code.value)) {
    closePagePasscode(true);
  } else {
    error.value = 'Incorrect password';
    code.value = '';
  }
}

function cancel() {
  closePagePasscode(false);
}
</script>
