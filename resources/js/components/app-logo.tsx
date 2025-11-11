import { SharedData } from '@/types';
import { usePage } from '@inertiajs/react';

export default function AppLogo() {
    const { name } = usePage<SharedData>().props;
    return <img className='h-12' src='/logo.png' alt='App Logo' />;
}
