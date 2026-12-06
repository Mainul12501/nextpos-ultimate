import { reactive } from 'vue';

/**
 * Page passcode lock.
 *
 * Any route with `meta: { passcode: true }` asks for this code before it loads
 * (see the guard in router/index.js). The prompt itself is
 * components/PagePasscodeDialog.vue, mounted once in App.vue.
 *
 * NOTE: this is a client-side lock only — the code ships in the JS bundle and
 * the page's API endpoints are not protected by it.
 */
export const PAGE_PASSCODE = '125011';

// Shared state between the router guard and the dialog component.
export const passcodeState = reactive({
    open: false,
    title: '',
    resolve: null,
});

/** Opens the dialog; resolves true when the right code is entered, false on cancel. */
export function requestPagePasscode(title = '') {
    // A pending prompt (e.g. a second navigation) is treated as cancelled.
    if (passcodeState.resolve) passcodeState.resolve(false);
    return new Promise(resolve => {
        passcodeState.title = title;
        passcodeState.resolve = resolve;
        passcodeState.open = true;
    });
}

export function checkPagePasscode(code) {
    return String(code) === PAGE_PASSCODE;
}

export function closePagePasscode(ok) {
    const resolve = passcodeState.resolve;
    passcodeState.open = false;
    passcodeState.resolve = null;
    if (resolve) resolve(ok);
}
