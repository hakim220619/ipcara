import { createInertiaApp } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import AuthLayout from '@/layouts/AuthLayout.vue';
import SettingsLayout from '@/layouts/settings/Layout.vue';
import { initializeFlashToast } from '@/lib/flashToast';
import { initializeTheme } from '@/lib/theme';

const appName = import.meta.env.VITE_APP_NAME || 'Laravel';

void createInertiaApp({
    title: (title) => (title ? `${title} - ${appName}` : appName),
    layout: (name) => {
        switch (true) {
            // Halaman tanpa layout bawaan: beranda, serta masuk & daftar yang memakai AuthSeruniLayout sendiri.
            case [
                'Welcome',
                'auth/Login',
                'auth/Register',
                'auth/VerifyEmail',
            ].includes(name):
                return null;
            case name.startsWith('auth/'):
                return AuthLayout;
            case name.startsWith('settings/'):
                return [AppLayout, SettingsLayout];
            default:
                return AppLayout;
        }
    },
    progress: {
        color: '#76C0EC',
    },
});

// This will listen for flash toast data from the server...
initializeFlashToast();
initializeTheme();
