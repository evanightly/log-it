import LogbookController from '@/actions/App/Http/Controllers/LogbookController';
import UserController from '@/actions/App/Http/Controllers/UserController';
import WorkLocationController from '@/actions/App/Http/Controllers/WorkLocationController';
import { NavFooter } from '@/components/nav-footer';
import { NavMain } from '@/components/nav-main';
import { NavUser } from '@/components/nav-user';
import { Sidebar, SidebarContent, SidebarFooter, SidebarHeader, SidebarMenu, SidebarMenuButton, SidebarMenuItem } from '@/components/ui/sidebar';
import { useInitials } from '@/hooks/use-initials';
import { dashboard } from '@/routes';
import { SharedData, type NavItem } from '@/types';
import { RoleEnum } from '@/types/enums.generated';
import { Link, usePage } from '@inertiajs/react';
import { BookOpen, Building, LayoutGrid, User } from 'lucide-react';
import AppLogo from './app-logo';

export function AppSidebar() {
    const page = usePage<SharedData>();
    const { auth } = page.props;
    const getInitials = useInitials();
    const isSuperAdmin = auth.user.role === RoleEnum.SuperAdmin;
    const isAdmin = auth.user.role === RoleEnum.Admin;
    const isEmployee = auth.user.role === RoleEnum.Employee;

    const mainNavItems: NavItem[] = [];

    if (!isEmployee) {
        mainNavItems.push({
            title: 'Dasbor',
            href: dashboard(),
            icon: LayoutGrid,
        });
    }

    mainNavItems.push({
        title: 'Logbook',
        href: LogbookController.index(),
        icon: BookOpen,
    });
    if (isSuperAdmin || isAdmin) {
        mainNavItems.push(
            {
                title: 'Pengguna',
                href: UserController.index(),
                icon: User,
            },
            {
                title: 'Lokasi Kerja',
                href: WorkLocationController.index(),
                icon: Building,
            },
        );
    }

    const footerNavItems: NavItem[] = [
        // {
        //     title: 'Repository',
        //     href: 'https://github.com/laravel/react-starter-kit',
        //     icon: Folder,
        // },
        // {
        //     title: 'Documentation',
        //     href: 'https://laravel.com/docs/starter-kits#react',
        //     icon: BookOpen,
        // },
    ];

    return (
        <Sidebar collapsible='icon' variant='inset'>
            <SidebarHeader>
                <SidebarMenu>
                    <SidebarMenuItem>
                        <SidebarMenuButton size='lg' asChild>
                            <Link href={dashboard()} prefetch className='px-2 py-8'>
                                <AppLogo />
                            </Link>
                        </SidebarMenuButton>
                    </SidebarMenuItem>
                </SidebarMenu>
            </SidebarHeader>

            <SidebarContent>
                <NavMain items={mainNavItems} />
            </SidebarContent>

            <SidebarFooter>
                <NavFooter items={footerNavItems} className='mt-auto' />
                <NavUser />
            </SidebarFooter>
        </Sidebar>
    );
}
