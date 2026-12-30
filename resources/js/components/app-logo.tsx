import AppLogoIcon from './app-logo-icon';

export default function AppLogo() {
    return (
        <span className="flex min-w-0 items-center gap-2.5">
            <span className="masar-brand-mark !size-8 !rounded-lg">
                <AppLogoIcon />
            </span>
            <span className="min-w-0 font-bold tracking-wide"><bdi>MASAR</bdi></span>
        </span>
    );
}
