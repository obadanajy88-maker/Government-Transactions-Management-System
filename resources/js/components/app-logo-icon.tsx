import type { SVGAttributes } from 'react';

export default function AppLogoIcon(props: SVGAttributes<SVGElement>) {
    return (
        <svg
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            strokeWidth="1.7"
            strokeLinecap="round"
            strokeLinejoin="round"
            aria-hidden="true"
            focusable="false"
            {...props}
        >
            <path d="M5 19v-7a4 4 0 0 1 4-4h10 M15 4l4 4-4 4 M10 19v-3a2 2 0 0 1 2-2h6" />
        </svg>
    );
}
