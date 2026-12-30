import { useEffect, useState } from 'react';

export type Appearance = 'light' | 'dark' | 'system';

const colorPreference = '(prefers-color-scheme: dark)';

const getAppearance = (): Appearance => {
    if (typeof window === 'undefined') return 'light';

    const preference = window.localStorage.getItem('appearance');
    return preference === 'dark' || preference === 'system' ? preference : 'light';
};

function applyTheme(appearance: Appearance) {
    const dark = appearance === 'dark' || (appearance === 'system' && window.matchMedia(colorPreference).matches);
    document.documentElement.classList.toggle('dark', dark);
}

export function initializeTheme() {
    applyTheme(getAppearance());
    window.matchMedia(colorPreference).addEventListener('change', () => applyTheme(getAppearance()));
}

export function useAppearance() {
    const [appearance, setAppearance] = useState<Appearance>(getAppearance);

    function updateAppearance(mode: Appearance) {
        window.localStorage.setItem('appearance', mode);
        setAppearance(mode);
    }

    useEffect(() => applyTheme(appearance), [appearance]);

    return { appearance, updateAppearance };
}
