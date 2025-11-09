import { Alert, AlertDescription, AlertTitle } from '@/components/ui/alert';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import AppLayout from '@/layouts/app-layout';
import SettingsLayout from '@/layouts/settings/layout';
import { exchange } from '@/routes/settings/drive';
import type { BreadcrumbItem } from '@/types';
import { Head, useForm } from '@inertiajs/react';
import { useMemo, useState } from 'react';

interface DriveSettingsProps {
    authorization_url: string | null;
    credentials_ready: boolean;
    drive_enabled: boolean;
    has_refresh_token: boolean;
    feedback: {
        success?: string;
        error?: string;
        warning?: string;
    };
}

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Drive integration',
        href: '/settings/drive',
    },
];

export default function DriveSettings({ authorization_url, credentials_ready, drive_enabled, has_refresh_token, feedback }: DriveSettingsProps) {
    const form = useForm<{ code: string }>({
        code: '',
    });
    const [copyMessage, setCopyMessage] = useState<string | null>(null);

    const disableActions = !credentials_ready || form.processing;

    const statusList = useMemo(
        () => [
            {
                label: 'Google Drive integration',
                value: drive_enabled ? 'Enabled' : 'Disabled',
            },
            {
                label: 'Client ID & Secret',
                value: credentials_ready ? 'Configured' : 'Missing',
            },
            {
                label: 'Refresh token stored',
                value: has_refresh_token ? 'Available' : 'Not available',
            },
        ],
        [credentials_ready, drive_enabled, has_refresh_token],
    );

    const handleSubmit = (event: React.FormEvent<HTMLFormElement>) => {
        event.preventDefault();

        form.post(exchange().url, {
            preserveScroll: true,
            onSuccess: () => form.reset(),
        });
    };

    const handleCopy = async () => {
        if (!authorization_url) {
            return;
        }

        try {
            await navigator.clipboard.writeText(authorization_url);
            setCopyMessage('Authorization link copied to clipboard.');
            window.setTimeout(() => setCopyMessage(null), 3000);
        } catch (error) {
            setCopyMessage('Failed to copy the link. Please copy it manually.');
        }
    };

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title='Drive integration' />

            <SettingsLayout>
                <div className='space-y-6'>
                    <div className='space-y-2'>
                        <h1 className='text-2xl font-semibold text-foreground'>Google Drive Integration</h1>
                        <p className='text-sm text-muted-foreground'>Refresh the OAuth token used to publish logbook evidence to Google Drive.</p>
                    </div>

                    {feedback.success && (
                        <Alert>
                            <AlertTitle>Success</AlertTitle>
                            <AlertDescription>{feedback.success}</AlertDescription>
                        </Alert>
                    )}

                    {feedback.warning && (
                        <Alert>
                            <AlertTitle>Heads up</AlertTitle>
                            <AlertDescription>{feedback.warning}</AlertDescription>
                        </Alert>
                    )}

                    {feedback.error && (
                        <Alert variant='destructive'>
                            <AlertTitle>Error</AlertTitle>
                            <AlertDescription>{feedback.error}</AlertDescription>
                        </Alert>
                    )}

                    <div className='grid gap-3 rounded-lg border border-dashed p-4 text-sm sm:grid-cols-2'>
                        {statusList.map((item) => (
                            <div key={item.label}>
                                <p className='text-muted-foreground'>{item.label}</p>
                                <p className='font-medium text-foreground'>{item.value}</p>
                            </div>
                        ))}
                    </div>

                    {!credentials_ready && (
                        <Alert variant='destructive'>
                            <AlertTitle>Complete the OAuth credentials first</AlertTitle>
                            <AlertDescription>
                                Provide <code>LOGBOOK_DRIVE_OAUTH_CLIENT_ID</code> and <code>LOGBOOK_DRIVE_OAUTH_CLIENT_SECRET</code> in your
                                environment file, then return to this page.
                            </AlertDescription>
                        </Alert>
                    )}

                    <section className='space-y-4'>
                        <div className='space-y-2'>
                            <h2 className='text-lg font-semibold text-foreground'>Authorization steps</h2>
                            <ol className='list-decimal space-y-1 pl-5 text-sm text-muted-foreground'>
                                <li>Open the Google authorization link below.</li>
                                <li>Grant full access to Google Drive when prompted.</li>
                                <li>Copy the verification code displayed by Google.</li>
                                <li>Paste the code into the form and submit it.</li>
                            </ol>
                        </div>

                        <div className='space-y-2'>
                            <Label htmlFor='authorization-url'>Google authorization link</Label>
                            <div className='flex flex-col gap-2 sm:flex-row'>
                                <Input
                                    id='authorization-url'
                                    value={authorization_url ?? 'OAuth credentials are incomplete.'}
                                    readOnly
                                    className='flex-1'
                                />
                                <Button type='button' onClick={handleCopy} disabled={!authorization_url} variant='secondary'>
                                    Copy link
                                </Button>
                                <Button
                                    type='button'
                                    disabled={!authorization_url}
                                    onClick={() => {
                                        if (authorization_url) {
                                            window.open(authorization_url, '_blank', 'noopener,noreferrer');
                                        }
                                    }}
                                >
                                    Open link
                                </Button>
                            </div>
                            {copyMessage && <p className='text-xs text-muted-foreground'>{copyMessage}</p>}
                        </div>

                        <form className='space-y-4' onSubmit={handleSubmit}>
                            <div className='space-y-2'>
                                <Label htmlFor='code'>Google verification code</Label>
                                <Input
                                    id='code'
                                    name='code'
                                    value={form.data.code}
                                    onChange={(event) => form.setData('code', event.target.value)}
                                    placeholder='Paste the verification code here'
                                    disabled={disableActions}
                                />
                                {form.errors.code && <p className='text-xs text-destructive'>{form.errors.code}</p>}
                            </div>

                            <div className='flex flex-col gap-3 sm:flex-row sm:items-center'>
                                <Button type='submit' disabled={disableActions}>
                                    {form.processing ? 'Saving…' : 'Save refresh token'}
                                </Button>
                                <p className='text-xs text-muted-foreground'>
                                    The application cache will clear automatically after the token is updated.
                                </p>
                            </div>
                        </form>
                    </section>
                </div>
            </SettingsLayout>
        </AppLayout>
    );
}
